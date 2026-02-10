<?php

namespace App\FluentCode\Schema\Screens;

use App\FluentCode\Interfaces\IsComponent;

class Page
{
    protected ?string $title = null;
    protected ?string $description = null;
    protected ?string $icon = null;
    protected ?string $navigationUrl = null;
    protected ?int $navigationSort = null;
    protected ?string $navigationGroup = null;
    protected array $schema = [];
    protected mixed $renderCallback = null;

    /**
     * Create a new Page instance
     */
    public static function make(): static
    {
        return new static();
    }

    /**
     * Set the page title
     */
    public function title(string $title): self
    {
        $this->title = $title;
        return $this;
    }

    /**
     * Get the page title
     */
    public function getTitle(): ?string
    {
        return $this->title;
    }

    /**
     * Set the page description
     */
    public function description(string $description): self
    {
        $this->description = $description;
        return $this;
    }

    /**
     * Get the page description
     */
    public function getDescription(): ?string
    {
        return $this->description;
    }

    /**
     * Set the page icon
     */
    public function icon(string $icon): self
    {
        $this->icon = $icon;
        return $this;
    }

    /**
     * Get the page icon
     */
    public function getIcon(): ?string
    {
        return $this->icon;
    }

    /**
     * Set the navigation URL
     */
    public function navigationUrl(string $url): self
    {
        $this->navigationUrl = $url;
        return $this;
    }

    /**
     * Get the navigation URL
     */
    public function getNavigationUrl(): ?string
    {
        return $this->navigationUrl;
    }

    /**
     * Set the navigation sort order
     */
    public function navigationSort(int $sort): self
    {
        $this->navigationSort = $sort;
        return $this;
    }

    /**
     * Get the navigation sort order
     */
    public function getNavigationSort(): ?int
    {
        return $this->navigationSort;
    }

    /**
     * Set the navigation group
     */
    public function navigationGroup(string $group): self
    {
        $this->navigationGroup = $group;
        return $this;
    }

    /**
     * Get the navigation group
     */
    public function getNavigationGroup(): ?string
    {
        return $this->navigationGroup;
    }

    /**
     * Set the entire schema array
     */
    public function schema(array $schema): self
    {
        $this->schema = $schema;
        return $this;
    }

    /**
     * Add a component to the schema
     */
    public function addComponent(IsComponent $component): self
    {
        $this->schema[] = $component;
        return $this;
    }

    /**
     * Add multiple components to the schema
     */
    public function addComponents(array $components): self
    {
        foreach ($components as $component) {
            if ($component instanceof IsComponent) {
                $this->addComponent($component);
            }
        }
        return $this;
    }

    /**
     * Get the schema array
     */
    public function getSchema(): array
    {
        return $this->schema;
    }

    /**
     * Set a custom render callback
     */
    public function render(callable $callback): self
    {
        $this->renderCallback = $callback;
        return $this;
    }

    /**
     * Execute the render callback or return default render
     */
    public function executeRender(): mixed
    {
        if ($this->renderCallback !== null) {
            return call_user_func($this->renderCallback, $this);
        }

        return $this->defaultRender();
    }

    /**
     * Default render implementation
     */
    protected function defaultRender(): array
    {
        return $this->toArray();
    }

    /**
     * Convert the page to an array representation
     */
    public function toArray(): array
    {
        return [
            'title' => $this->title,
            'description' => $this->description,
            'icon' => $this->icon,
            'navigationUrl' => $this->navigationUrl,
            'navigationSort' => $this->navigationSort,
            'navigationGroup' => $this->navigationGroup,
            'schema' => array_map(function ($component) {
                return $component instanceof IsComponent
                    ? $component->toArray()
                    : $component;
            }, $this->schema),
        ];
    }

    /**
     * Convert the page to JSON
     */
    public function toJson(int $options = 0): string
    {
        return json_encode($this->toArray(), $options);
    }
}
