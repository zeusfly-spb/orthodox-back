<?php

declare(strict_types=1);

namespace App\Services;

use App\Contracts\Services\TourInheritanceServiceInterface;
use App\Models\Tour\Tour;
use App\Models\TourOperator\TourOperator;
use Illuminate\Support\Facades\DB;
use Throwable;

readonly class TourInheritanceService implements TourInheritanceServiceInterface
{
    /**
     * Создать дочерний тур из шаблона
     *
     * @throws Throwable
     */
    public function createModelFromTemplate(Tour $template, array $validData, TourOperator $operator): Tour
    {
        return DB::transaction(function () use ($template, $validData, $operator) {
            $templateData = $template->only($template->getFillable());
            $validData = collect($validData)->only($template->getFillable())->toArray();
            $validData = array_merge($validData, ['is_template' => false]);

            $childData = array_merge(
                $templateData,
                array_filter($validData, fn ($value): bool => $value !== null),
                [Tour::TEMPLATE_KEY => $template->getKey()]
            );

            $child = $operator->tours()->create($childData);

            $this->copyRelations($template, $child);

            return $child->load(Tour::RELATIONS);
        });
    }

    /**
     * Копировать отношения от родителя к ребенку
     */
    public function copyRelations(Tour $template, Tour $model): void
    {
        // Copy taxonomies
        $this->copyTaxonomies($template, $model);
        // Copy days
        $this->copyDays($template, $model);
        // Copy notes
        $this->copyNotes($template, $model);
        // Copy services
        $this->copyServices($template, $model);
        // Copy points
        $this->copyPoints($template, $model);
    }

    protected function copyTaxonomies(Tour $template, Tour $model): void
    {
        if ($template->taxonomies->isNotEmpty()) {
            $taxonomyIds = $template->taxonomies->pluck('id');
            $model->taxonomies()->sync($taxonomyIds);
        }
    }

    protected function copyServices(Tour $template, Tour $model): void
    {
        if ($template->services->isNotEmpty()) {
            foreach ($template->services as $service) {
                $model->services()->create(collect($service)->only($service->getFillable())->toArray());
            }
        }
    }

    protected function copyDays(Tour $template, Tour $model): void
    {
        if ($template->days->isNotEmpty()) {
            foreach ($template->days as $day) {
                $model->days()->create(collect($day)->only($day->getFillable())->toArray());
            }
        }
    }

    protected function copyNotes(Tour $template, Tour $model): void
    {
        if ($template->notes->isNotEmpty()) {
            foreach ($template->notes as $note) {
                $model->notes()->create(collect($note)->only($note->getFillable())->toArray());
            }
        }
    }

    protected function copyPoints(Tour $template, Tour $model): void
    {
        if ($template->points->isNotEmpty()) {
            foreach ($template->points as $point) {
                $newPoint = $model->points()->create(collect($point)->only($point->getFillable())->toArray());

                if ($point->geoLocation) {
                    $newPoint->storeGeoLocation(
                        $point->geoLocation->latitude,
                        $point->geoLocation->longitude
                    );
                }
            }
        }
    }
}
