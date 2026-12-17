@canany(['students.view', 'employees.view'])

    {{-- Desktop Search --}}
    <li class="nav-item d-none d-xl-flex align-items-center me-3">
        <form action="{{ route('admin.global-search.index') }}"
              method="GET">

            <div class="input-group input-group-sm flex-nowrap">

                <input type="search"
                       name="q"
                       class="form-control"
                       placeholder="Name or mobile"
                       minlength="3"
                       maxlength="80"
                       required>

                <button type="submit"
                        class="btn btn-primary"
                        style="background-color:#6b51df; border-color:#6b51df;">
                    <i class="mdi mdi-magnify"></i>
                    Search
                </button>

            </div>
        </form>
    </li>

    {{-- Mobile Floating Search --}}
    <li class="d-xl-none list-unstyled">
        <div id="mobileFloatingSearch">

            <button type="button"
                    class="btn rounded-pill shadow"
                    id="mobileSearchToggle"
                    aria-expanded="false"
                    aria-controls="mobileSearchBox"
                    style="background-color:#6b51df; color:#fff;">

                <i class="mdi mdi-magnify"></i> Search

            </button>

            <div id="mobileSearchBox"
                 class="bg-white shadow border rounded p-3"
                 hidden>

                <form action="{{ route('admin.global-search.index') }}"
                      method="GET">

                    <div class="input-group">

                        <input type="search"
                               name="q"
                               id="mobileSearchInput"
                               class="form-control"
                               placeholder="Name or mobile"
                               minlength="3"
                               maxlength="80"
                               required>

                        <button type="submit"
                                class="btn"
                                style="background-color:#6b51df; color:#fff;">
                            Search
                        </button>

                    </div>

                </form>
            </div>

        </div>
    </li>

    <style>
        #mobileFloatingSearch {
            position: fixed;
            bottom: calc(20px + env(safe-area-inset-bottom));
            right: 15px;
            z-index: 1035;
        }

        #mobileSearchBox {
            position: absolute;
            bottom: 55px;
            right: 0;
            width: min(340px, calc(100vw - 30px));
        }

        #mobileSearchInput {
            font-size: 16px;
        }

        @media (min-width: 1200px) {
            #mobileFloatingSearch {
                display: none !important;
            }
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const floatingSearch = document.getElementById('mobileFloatingSearch');
            const toggle = document.getElementById('mobileSearchToggle');
            const box = document.getElementById('mobileSearchBox');
            const input = document.getElementById('mobileSearchInput');

            // Keep floating search outside the header's CSS restrictions.
            document.body.appendChild(floatingSearch);

            toggle.addEventListener('click', function () {
                box.hidden = !box.hidden;

                toggle.setAttribute('aria-expanded', String(!box.hidden));

                if (!box.hidden) {
                    input.focus();
                }
            });

            document.addEventListener('click', function (event) {
                if (!floatingSearch.contains(event.target)) {
                    box.hidden = true;
                    toggle.setAttribute('aria-expanded', 'false');
                }
            });

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') {
                    box.hidden = true;
                    toggle.setAttribute('aria-expanded', 'false');
                }
            });

        });
    </script>

@endcanany