<?php

namespace Medarbi\GeneralSettings;

use BackedEnum;
use Closure;
use Filament\Contracts\Plugin;
use Filament\Facades\Filament;
use Filament\Panel;
use Filament\Support\Concerns\EvaluatesClosures;
use Illuminate\Contracts\Support\Htmlable;

class GeneralSettingsPlugin implements Plugin
{
	use EvaluatesClosures;

    public Closure | bool $access = true;

    public Closure | bool $shouldRegisterNavigation = true;

    protected string|\Closure|null $navigationGroup = null;

    protected int|\Closure $navigationSort = 1;

    protected string | BackedEnum | Htmlable | Closure | false | null $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected string|\Closure|null $navigationLabel = null;

    protected string|\Closure|null $navigationTitle = null;

    protected string|\Closure $navigationSlug = 'general-settings';



    public Closure | bool $showApplicationTab = true;

    public Closure | bool $ShowSeoTab = true;

    public Closure | bool $ShowEmailTab = false;

    public Closure | bool $ShowCustomTab = false;

    public Closure | bool $ShowLogoFaviconTab = false;

    public Closure | bool $ShowAnalyticsTab = false;

    public Closure | bool $ShowSocialNetworksTab = false;


    protected string $logoDirectory = 'logo';

    protected array | string $logoRules = ['max:1024'];


    protected ?string $customViewPageClass = null;



    public function getId(): string
    {
        return 'general-settings';
    }

    public static function make(): static
    {
        return app(static::class);
    }

    public static function get(): static
    {
        /** @var static $plugin */
        $plugin = filament(app(static::class)->getId());

        return $plugin;
    }

    protected function preparePages(): array
    {
    	return[
    		$this->getViewPageClass(),
    	];
    }

    protected function getViewPageClass(): string
    {
    	return $this->customViewPageClass ?? Pages\GeneralSettings::class;
    }

    public function viewPage(string $class)
    {
    	$this->customViewPageClass = $class;

    	return $this;
    }


    public function register(Panel $panel): void
    {
        $panel
            ->pages(
            	$this->preparePages()
            );
    }

    public function boot(Panel $panel): void
    {
        //
    }


    public function navigationIcon(string | BackedEnum | Htmlable | Closure | null $value): static
    {
        $this->navigationIcon = filled($value) ? $value : false;

        return $this;
    }

    public function getNavigationIcon(): ?string
    {
        return ! empty($this->navigationIcon) ? $this->evaluate($this->navigationIcon) : null;
    }

    public function navigationSlug(Closure | string $value ): static
    {
        $this->navigationSlug = $value;

        return $this;
    }

    public function getNavigationSlug(): string
    {
        return $this->evaluate($this->navigationSlug);
    }

    public function navigationTitle(Closure | string $value = ''): static
    {
        $this->navigationTitle = $value;

        return $this;
    }

    public function getNavigationTitle(): ?string
    {
        return ! empty($this->navigationTitle) ? $this->evaluate($this->navigationTitle) : null;
    }

    public function navigationLabel(Closure | string $value = ''): static
    {
        $this->navigationLabel = $value;

        return $this;
    }

    public function getNavigationLabel(): ?string
    {
        return ! empty($this->navigationLabel) ? $this->evaluate($this->navigationLabel) : null;
    }

    public function navigationGroup(Closure | string $value = ''): static
    {
        $this->navigationGroup = $value;

        return $this;
    }

    public function getNavigationGroup(): ?string
    {
        return ! empty($this->navigationGroup) ? $this->evaluate($this->navigationGroup) : null;
    }









	public function showApplicationTab(Closure|bool $value = true): static
	{
	    $this->showApplicationTab = $value;
        
	    return $this;
	}

	public function getShowApplicationTab(): bool
	{
	    return $this->evaluate($this->showApplicationTab);
	}


	public function ShowSeoTab(Closure|bool $value = true): static
	{
	    $this->ShowSeoTab = $value;
	    return $this;
	}

	public function getShowSeoTab(): bool
	{
	    return $this->evaluate($this->ShowSeoTab);
	}


	public function ShowLogoFaviconTab(Closure|bool $value = false): static
	{
	    $this->ShowLogoFaviconTab = $value;
	    return $this;
	}

	public function getShowLogoFaviconTab(): bool
	{
	    return $this->evaluate($this->ShowLogoFaviconTab);
	}


	public function ShowEmailTab(Closure|bool $value = true): static
	{
	    $this->ShowEmailTab = $value;
	    return $this;
	}

	public function getShowEmailTab(): bool
	{
	    return $this->evaluate($this->ShowEmailTab);
	}

	
	public function ShowCustomTab(Closure|bool $value = false): static
	{
	    $this->shouldShowCustomTab = $value;
	    return $this;
	}

	public function getShowCustomTab(): bool
	{
	    return $this->evaluate($this->ShowCustomTab);
	}


	public function ShowAnalyticsTab(Closure|bool $value = true): static
	{
	    $this->ShowAnalyticsTab = $value;
	    return $this;
	}

	public function getShowAnalyticsTab(): bool
	{
	    return $this->evaluate($this->ShowAnalyticsTab);
	}


	public function ShowSocialNetworksTab(Closure|bool $value = false): static
	{
	    $this->ShowSocialNetworksTab = $value;
	    return $this;
	}

	public function getShowSocialNetworksTab(): bool
	{
	    return $this->evaluate($this->ShowSocialNetworksTab);
	}











	

    

    





    public function navigationSort(Closure | int $value = 100): static
    {
        $this->navigationSort = $value;

        return $this;
    }

    public function getNavigationSort(): int
    {
        return $this->evaluate($this->navigationSort);
    }

    

    public function canAccess(Closure | bool $value = true): static
    {
        $this->access = $value;

        return $this;
    }

    public function getCanAccess(): bool
    {
        return $this->evaluate($this->access);
    }

    public function shouldRegisterNavigation(Closure | bool $value = true): static
    {
        $this->shouldRegisterNavigation = $value;

        return $this;
    }

    public function getShouldRegisterNavigation(): bool
    {
        return $this->evaluate($this->shouldRegisterNavigation);
    }






}
