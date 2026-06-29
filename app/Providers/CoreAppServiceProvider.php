<?php

namespace App\Providers;

use App\Repositories\Implementations\BlogRepository;
use App\Repositories\Implementations\CommunicationTemplateRepository;
use App\Repositories\Implementations\EnquiryRepository;
use App\Repositories\Implementations\LoginRepository;
use App\Repositories\Implementations\MenuItemRepository;
use App\Repositories\Implementations\PageRepository;
use App\Repositories\Implementations\PartyRepository;
use App\Repositories\Implementations\RoleRepository;
use App\Repositories\Interfaces\BlogRepositoryInterface;
use App\Repositories\Interfaces\CommunicationTemplateRepositoryInterface;
use App\Repositories\Interfaces\EnquiryRepositoryInterface;
use App\Repositories\Interfaces\LoginRepositoryInterface;
use App\Repositories\Interfaces\MenuItemRepositoryInterface;
use App\Repositories\Interfaces\PageRepositoryInterface;
use App\Repositories\Interfaces\PartyRepositoryInterface;
use App\Repositories\Interfaces\RoleRepositoryInterface;
use Illuminate\Support\ServiceProvider;
use App\Repositories\Implementations\LeadRepository;
use App\Repositories\Interfaces\LeadRepositoryInterface;
use App\Repositories\Implementations\LeadSourceRepository;
use App\Repositories\Interfaces\LeadSourceRepositoryInterface;
use App\Repositories\Implementations\LeadStatusRepository;
use App\Repositories\Interfaces\LeadStatusRepositoryInterface;
use App\Repositories\Implementations\LeadActivityRepository;
use App\Repositories\Interfaces\LeadActivityRepositoryInterface;
use App\Repositories\Implementations\LeadAssignmentRepository;
use App\Repositories\Interfaces\LeadAssignmentRepositoryInterface;
use App\Repositories\Implementations\LeadContactRepository;
use App\Repositories\Interfaces\LeadContactRepositoryInterface;
use App\Repositories\Implementations\LeadNoteRepository;
use App\Repositories\Interfaces\LeadNoteRepositoryInterface;


class CoreAppServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        /*Do not change below one start here*/
        $this->app->bind(BlogRepositoryInterface::class,BlogRepository::class);
        $this->app->bind(LoginRepositoryInterface::class, LoginRepository::class);
        /*Do not change below one end here*/

        $this->app->bind(PartyRepositoryInterface::class, PartyRepository::class);
        $this->app->bind(CommunicationTemplateRepositoryInterface::class, CommunicationTemplateRepository::class);
        $this->app->bind(RoleRepositoryInterface::class, RoleRepository::class);
        $this->app->bind(MenuItemRepositoryInterface::class, MenuItemRepository::class);
        $this->app->bind(PageRepositoryInterface::class, PageRepository::class);
        $this->app->bind(EnquiryRepositoryInterface::class, EnquiryRepository::class);
        $this->app->bind(LeadRepositoryInterface::class, LeadRepository::class);
        $this->app->bind(LeadSourceRepositoryInterface::class, LeadSourceRepository::class);
        $this->app->bind(LeadStatusRepositoryInterface::class, LeadStatusRepository::class);
        $this->app->bind(LeadActivityRepositoryInterface::class, LeadActivityRepository::class);
        $this->app->bind(LeadAssignmentRepositoryInterface::class, LeadAssignmentRepository::class);
        $this->app->bind(LeadContactRepositoryInterface::class, LeadContactRepository::class);
        $this->app->bind(LeadNoteRepositoryInterface::class, LeadNoteRepository::class);

    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
