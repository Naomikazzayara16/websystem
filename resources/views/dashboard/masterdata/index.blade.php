<x-app-layout>
    @section('title', 'Master Data')

    @push('page-css')
    <style>

    </style>
    @endpush

    <!-- Content Start -->
    <div class="hidden z-[1049] fixed inset-0 bg-slate-900/40 dark:bg-zink-800/70 backdrop-overlay" id="backDropDrawer"></div>
    <div>
        <div>
            <ul class="flex flex-wrap w-full text-sm font-medium text-center border-b border-slate-200 dark:border-zink-500 nav-tabs">
                <li class="group active" id="office-tab">
                    <a href="javascript:void(0);" data-tab-toggle data-target="office" class="inline-block px-4 py-2 text-base transition-all duration-300 ease-linear rounded-t-md text-slate-500 dark:text-zink-200 border border-transparent border-t-2 group-[.active]:text-custom-500 group-[.active]:border-slate-200 dark:group-[.active]:border-zink-500 group-[.active]:border-t-custom-500 dark:group-[.active]:border-t-custom-500 group-[.active]:border-b-white dark:group-[.active]:border-b-zink-700 hover:text-custom-500 active:text-custom-500 dark:hover:text-custom-500 dark:active:text-custom-500 -mb-[1px]"><i data-lucide="building" class="inline-block mr-1 size-4"></i> <span class="align-middle">Office</span></a>
                </li>
                <li class="group" id="department-tab">
                    <a href="javascript:void(0);" data-tab-toggle data-target="department" class="inline-block px-4 py-2 text-base transition-all duration-300 ease-linear rounded-t-md text-slate-500 dark:text-zink-200 border border-transparent border-t-2 group-[.active]:text-custom-500 group-[.active]:border-slate-200 dark:group-[.active]:border-zink-500 group-[.active]:border-t-custom-500 dark:group-[.active]:border-t-custom-500 group-[.active]:border-b-white dark:group-[.active]:border-b-zink-700 hover:text-custom-500 active:text-custom-500 dark:hover:text-custom-500 dark:active:text-custom-500 -mb-[1px]"><i data-lucide="bar-chart4" class="inline-block mr-1 size-4"></i> <span class="align-middle">Department</span></a>
                </li>
                <li class="group" id="division-tab">
                    <a href="javascript:void(0);" data-tab-toggle data-target="division" class="inline-block px-4 py-2 text-base transition-all duration-300 ease-linear rounded-t-md text-slate-500 dark:text-zink-200 border border-transparent border-t-2 group-[.active]:text-custom-500 group-[.active]:border-slate-200 dark:group-[.active]:border-zink-500 group-[.active]:border-t-custom-500 dark:group-[.active]:border-t-custom-500 group-[.active]:border-b-white dark:group-[.active]:border-b-zink-700 hover:text-custom-500 active:text-custom-500 dark:hover:text-custom-500 dark:active:text-custom-500 -mb-[1px]"><i data-lucide="bar-chart-horizontal" class="inline-block mr-1 size-4"></i> <span class="align-middle">Division</span></a>
                </li>
                <li class="group" id="position-tab">
                    <a href="javascript:void(0);" data-tab-toggle data-target="position" class="inline-block px-4 py-2 text-base transition-all duration-300 ease-linear rounded-t-md text-slate-500 dark:text-zink-200 border border-transparent border-t-2 group-[.active]:text-custom-500 group-[.active]:border-slate-200 dark:group-[.active]:border-zink-500 group-[.active]:border-t-custom-500 dark:group-[.active]:border-t-custom-500 group-[.active]:border-b-white dark:group-[.active]:border-b-zink-700 hover:text-custom-500 active:text-custom-500 dark:hover:text-custom-500 dark:active:text-custom-500 -mb-[1px]"><i data-lucide="bar-chart4" class="inline-block mr-1 size-4"></i> <span class="align-middle">Position</span></a>
                </li>
            </ul>

            <div class="mt-5 tab-content">
                <div class="block tab-pane" id="office">
                    @include('dashboard.masterdata.office.index')
                </div>
                <div class="hidden tab-pane" id="department">
                    @include('dashboard.masterdata.department.index')
                </div>
                <div class="hidden tab-pane" id="division">
                    @include('dashboard.masterdata.division.index')
                </div>
                <div class="hidden tab-pane" id="position">
                    @include('dashboard.masterdata.position.index')
                </div>
            </div>
        </div>
    </div>
    <!-- Content End -->

    @push('page-js')
    <script>
        $(document).ready(function() {
            let activeTabMaster = localStorage.getItem("activeTabMaster") || "office";
            activateTab(activeTabMaster);

            document.querySelectorAll('a[data-tab-toggle]').forEach(function(tab) {
                tab.addEventListener('click', function() {
                    let target = tab.getAttribute('data-target');
                    localStorage.setItem("activeTabMaster", target);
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