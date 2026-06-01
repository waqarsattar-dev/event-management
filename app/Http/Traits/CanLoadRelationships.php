<?php

use App\Http\Traits;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Query\Builder as QueryBuilder;

trait CanLoadRelationships
{

    public function loadRelationships(
        Model|QueryBuilder|EloquentBuilder $for,
        ?array $relations = null,
    ): Model|QueryBuilder|EloquentBuilder {

        $relations = $relations ?? $this->relations ?? [];

        $include = request()->query('include');

        if (!$include) {
            return $for;
        }

        $requestedRelations = array_map(
            'trim',
            explode(',', $include)
        );

        $loadRelations = array_intersect(
            $requestedRelations,
            $relations
        );

        if ($for instanceof Model) {
            $for->load($loadRelations);
        } else {
            $for->with($loadRelations);
        }

        return $for;
    }

    public function shouldIncludeRelation(string $relation): bool
    {
        $include = request()->query('include');

        if (!$include) {
            return false;
        }

        $relations = array_map('trim', explode(',', $include));

        return in_array($relation, $relations);
    }
}
