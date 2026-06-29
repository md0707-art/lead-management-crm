<!--sidebar wrapper -->
<div class="sidebar-wrapper" data-simplebar="true">
    <div class="sidebar-header">
        <div>
            <img src="{{ asset('backend/assets/images/logo.png') }}" class="logo-icon" alt="logo icon" height="75"
                width="75">
        </div>
        <div>
            <h6 class="logo-text">Admin</h6>
        </div>
        <div class="toggle-icon ms-auto"><i class='bx bx-arrow-back'></i>
        </div>
    </div>
    <!--navigation-->
    <ul class="metismenu" id="menu">
        <li>
            <a href="{{route('admin-dashboard')}}">
                <div class="parent-icon"><i class='bx bx-home-alt'></i>
                </div>
                <div class="menu-title">Dashboard</div>
            </a>
        </li>
        <li>
            <a href="{{route('admin-pages')}}">
                <div class="parent-icon"><i class='bx bx-repeat'></i>
                </div>
                <div class="menu-title">Pages</div>
            </a>
        </li>
        <li>
            <a href="{{route('admin-blogs')}}">
                <div class="parent-icon"><i class='bx bx-repeat'></i>
                </div>
                <div class="menu-title">Blogs</div>
            </a>
        </li>

        <li>
            <a href="{{route('parties.index')}}">
                <div class="parent-icon"><i class='bx bx-repeat'></i>
                </div>
                <div class="menu-title">Party</div>
            </a>
        </li>


        <li>
            <a href="{{route('admin-enquiry')}}">
                <div class="parent-icon"><i class='bx bx-repeat'></i>
                </div>
                <div class="menu-title">Enquiry</div>
            </a>
        </li>


        <li>
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon"><i class='bx bx-user-pin'></i></div>
                <div class="menu-title">Lead Management</div>
            </a>
            <ul>
                <li><a href="{{ route('leads.index') }}"><i class="bx bx-right-arrow-alt"></i> Leads</a></li>
                <li><a href="{{ route('lead-sources.index') }}"><i class="bx bx-right-arrow-alt"></i> Lead Sources</a>
                </li>
                <li><a href="{{ route('lead-statuses.index') }}"><i class="bx bx-right-arrow-alt"></i> Lead Status</a>
                </li>
                <!-- <li><a href="{{ route('lead-activities.index') }}"><i class="bx bx-right-arrow-alt"></i> Lead Activities</a></li> -->
                <li><a href="{{ route('lead-assignments.index') }}"><i class="bx bx-right-arrow-alt"></i> Lead
                        Assignments</a></li>
                <li><a href="{{ route('lead-contacts.index') }}"><i class="bx bx-right-arrow-alt"></i> Lead Contacts</a>
                </li>
                <!-- <li><a href="{{ route('lead-notes.index') }}"><i class="bx bx-right-arrow-alt"></i> Lead Notes</a></li> -->
            </ul>
        </li>


        @include('backend.layout.erpnavbar')
    </ul>
    <!--end navigation-->
</div>
<!--end sidebar wrapper -->