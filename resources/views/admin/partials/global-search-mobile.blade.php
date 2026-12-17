@canany(['students.view', 'employees.view'])

    <style>
        @media (max-width: 1199.98px) {

            /* Hide previous mobile search icon */
            [data-bs-target="#mobile-global-search"] {
                display: none !important;
            }

            #mobileSearchButton {
                position: fixed;
                bottom: 20px;
                right: 15px;
                z-index: 1035;
                background-color: #6b51df;
                color: #fff;
                border-radius: 30px;
                padding: 10px 18px;
            }

            #mobileSearchBox {
                position: fixed;
                bottom: 80px;
                left: 15px;
                right: 15px;
                z-index: 1035;
                background: #fff;
                border-radius: 10px;
                padding: 15px;
            }

            #mobileSearchBox input {
                font-size: 16px;
            }
        }
    </style>

    <div class="d-xl-none" id="mobileSearchWrapper">

        {{-- Floating Search Button --}}
        <button type="button"
                id="mobileSearchButton"
                class="btn shadow"
                data-bs-toggle="collapse"
                data-bs-target="#mobileSearchBox"
                aria-expanded="false"
                aria-controls="mobileSearchBox">

            <i class="mdi mdi-magnify"></i> Search

        </button>

        {{-- Search Input --}}
        <div class="collapse shadow border"
             id="mobileSearchBox">

            <form method="GET"
                  action="{{ route('admin.global-search.index') }}">

                <div class="input-group">

                    <input type="search"
                           name="q"
                           class="form-control"
                           placeholder="Name or mobile"
                           minlength="3"
                           maxlength="80"
                           required>

                    <button type="submit"
                            class="btn"
                            style="background-color:#6b51df;color:#fff;">
                        Search
                    </button>

                </div>

            </form>

        </div>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const wrapper = document.getElementById('mobileSearchWrapper');

            if (wrapper) {
                document.body.appendChild(wrapper);
            }

        });
    </script>

@endcanany