<x-app-layout>
    @section('title', 'User Edit')

    @push('page-css')
    <style>

    </style>
    @endpush

    <!-- Content Start -->
    <div class="hidden z-[1049] fixed inset-0 bg-slate-900/40 dark:bg-zink-800/70 backdrop-overlay" id="backDropDrawer"></div>
    <div>
        <div>
            <ul class="flex flex-wrap w-full text-sm font-medium text-center border-b border-slate-200 dark:border-zink-500 nav-tabs">
                <li class="group active" id="personal-tab">
                    <a href="javascript:void(0);" data-tab-toggle data-target="personal" class="inline-block px-4 py-2 text-base transition-all duration-300 ease-linear rounded-t-md text-slate-500 dark:text-zink-200 border border-transparent border-t-2 group-[.active]:text-custom-500 group-[.active]:border-slate-200 dark:group-[.active]:border-zink-500 group-[.active]:border-t-custom-500 dark:group-[.active]:border-t-custom-500 group-[.active]:border-b-white dark:group-[.active]:border-b-zink-700 hover:text-custom-500 active:text-custom-500 dark:hover:text-custom-500 dark:active:text-custom-500 -mb-[1px]"><i data-lucide="user-check" class="inline-block mr-1 size-4"></i> <span class="align-middle">Personal Detail</span></a>
                </li>
                <li class="group" id="family-tab">
                    <a href="javascript:void(0);" data-tab-toggle data-target="family" class="inline-block px-4 py-2 text-base transition-all duration-300 ease-linear rounded-t-md text-slate-500 dark:text-zink-200 border border-transparent border-t-2 group-[.active]:text-custom-500 group-[.active]:border-slate-200 dark:group-[.active]:border-zink-500 group-[.active]:border-t-custom-500 dark:group-[.active]:border-t-custom-500 group-[.active]:border-b-white dark:group-[.active]:border-b-zink-700 hover:text-custom-500 active:text-custom-500 dark:hover:text-custom-500 dark:active:text-custom-500 -mb-[1px]"><i data-lucide="users" class="inline-block mr-1 size-4"></i> <span class="align-middle">Family Detail</span></a>
                </li>
                <li class="group" id="skill-tab">
                    <a href="javascript:void(0);" data-tab-toggle data-target="skill" class="inline-block px-4 py-2 text-base transition-all duration-300 ease-linear rounded-t-md text-slate-500 dark:text-zink-200 border border-transparent border-t-2 group-[.active]:text-custom-500 group-[.active]:border-slate-200 dark:group-[.active]:border-zink-500 group-[.active]:border-t-custom-500 dark:group-[.active]:border-t-custom-500 group-[.active]:border-b-white dark:group-[.active]:border-b-zink-700 hover:text-custom-500 active:text-custom-500 dark:hover:text-custom-500 dark:active:text-custom-500 -mb-[1px]"><i data-lucide="wrench" class="inline-block mr-1 size-4"></i> <span class="align-middle">Skills</span></a>
                </li>
                <li class="group" id="work-history-tab">
                    <a href="javascript:void(0);" data-tab-toggle data-target="work-history" class="inline-block px-4 py-2 text-base transition-all duration-300 ease-linear rounded-t-md text-slate-500 dark:text-zink-200 border border-transparent border-t-2 group-[.active]:text-custom-500 group-[.active]:border-slate-200 dark:group-[.active]:border-zink-500 group-[.active]:border-t-custom-500 dark:group-[.active]:border-t-custom-500 group-[.active]:border-b-white dark:group-[.active]:border-b-zink-700 hover:text-custom-500 active:text-custom-500 dark:hover:text-custom-500 dark:active:text-custom-500 -mb-[1px]"><i data-lucide="briefcase" class="inline-block mr-1 size-4"></i> <span class="align-middle">Work History</span></a>
                </li>
                <li class="group" id="project-history-tab">
                    <a href="javascript:void(0);" data-tab-toggle data-target="project-history" class="inline-block px-4 py-2 text-base transition-all duration-300 ease-linear rounded-t-md text-slate-500 dark:text-zink-200 border border-transparent border-t-2 group-[.active]:text-custom-500 group-[.active]:border-slate-200 dark:group-[.active]:border-zink-500 group-[.active]:border-t-custom-500 dark:group-[.active]:border-t-custom-500 group-[.active]:border-b-white dark:group-[.active]:border-b-zink-700 hover:text-custom-500 active:text-custom-500 dark:hover:text-custom-500 dark:active:text-custom-500 -mb-[1px]"><i data-lucide="folder-check" class="inline-block mr-1 size-4"></i> <span class="align-middle">Project History</span></a>
                </li>
                <li class="group" id="education-tab">
                    <a href="javascript:void(0);" data-tab-toggle data-target="education" class="inline-block px-4 py-2 text-base transition-all duration-300 ease-linear rounded-t-md text-slate-500 dark:text-zink-200 border border-transparent group-[.active]:text-custom-500 group-[.active]:border-slate-200 dark:group-[.active]:border-zink-500 group-[.active]:border-b-white dark:group-[.active]:border-b-zink-700 hover:text-custom-500 active:text-custom-500 dark:hover:text-custom-500 dark:active:text-custom-500 -mb-[1px]"><i data-lucide="graduation-cap" class="inline-block mr-1 size-4"></i> <span class="align-middle">Educations</span></a>
                </li>
                <li class="group" id="organization-tab">
                    <a href="javascript:void(0);" data-tab-toggle data-target="organization" class="inline-block px-4 py-2 text-base transition-all duration-300 ease-linear rounded-t-md text-slate-500 dark:text-zink-200 border border-transparent border-t-2 group-[.active]:text-custom-500 group-[.active]:border-slate-200 dark:group-[.active]:border-zink-500 group-[.active]:border-t-custom-500 dark:group-[.active]:border-t-custom-500 group-[.active]:border-b-white dark:group-[.active]:border-b-zink-700 hover:text-custom-500 active:text-custom-500 dark:hover:text-custom-500 dark:active:text-custom-500 -mb-[1px]"><i data-lucide="network" class="inline-block mr-1 size-4"></i> <span class="align-middle">Organizations</span></a>
                </li>
                <li class="group" id="courses-tab">
                    <a href="javascript:void(0);" data-tab-toggle data-target="courses" class="inline-block px-4 py-2 text-base transition-all duration-300 ease-linear rounded-t-md text-slate-500 dark:text-zink-200 border border-transparent border-t-2 group-[.active]:text-custom-500 group-[.active]:border-slate-200 dark:group-[.active]:border-zink-500 group-[.active]:border-t-custom-500 dark:group-[.active]:border-t-custom-500 group-[.active]:border-b-white dark:group-[.active]:border-b-zink-700 hover:text-custom-500 active:text-custom-500 dark:hover:text-custom-500 dark:active:text-custom-500 -mb-[1px]"><i data-lucide="book-check" class="inline-block mr-1 size-4"></i> <span class="align-middle">Courses</span></a>
                </li>
            </ul>

            <div class="mt-5 tab-content">
                <div class="block tab-pane" id="personal">
                    @include('dashboard.humanresources.user.user_edit.personal_edit')
                </div>
                <div class="hidden tab-pane" id="family">
                    @include('dashboard.humanresources.user.user_edit.family')
                </div>
                <div class="hidden tab-pane" id="skill">
                    @include('dashboard.humanresources.user.user_edit.skill')
                </div>
                <div class="hidden tab-pane" id="work-history">
                    @include('dashboard.humanresources.user.user_edit.work_history')
                </div>
                <div class="hidden tab-pane" id="project-history">
                    @include('dashboard.humanresources.user.user_edit.project_history')
                </div>
                <div class="hidden tab-pane" id="education">
                    @include('dashboard.humanresources.user.user_edit.education')
                </div>
                <div class="hidden tab-pane" id="organization">
                    @include('dashboard.humanresources.user.user_edit.organization')
                </div>
                <div class="hidden tab-pane" id="courses">
                    @include('dashboard.humanresources.user.user_edit.courses')
                </div>
            </div>
        </div>
    </div>
    <!-- Content End -->

    @push('page-js')
    <script>
        $(document).ready(function() {
            let activeTab = localStorage.getItem("activeTabUserEdit") || "personal";

            activateTab(activeTab);

            document.querySelectorAll('a[data-tab-toggle]').forEach(function(tab) {
                tab.addEventListener('click', function() {
                    let target = tab.getAttribute('data-target');
                    localStorage.setItem("activeTabUserEdit", target);
                    activateTab(target);
                });
            });

            function activateTab(tabId) {
                document.querySelectorAll(".tab-pane").forEach(function(pane) {
                    pane.classList.add("hidden");
                });

                document.querySelectorAll(".group").forEach(function(item) {
                    item.classList.remove("active");
                });

                document.getElementById(tabId).classList.remove("hidden");
                document.getElementById(`${tabId}-tab`).classList.add("active");
            }
        });
    </script>
    @endpush
</x-app-layout>