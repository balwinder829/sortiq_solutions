<div class="row g-3 mb-4 manual-summary-cards">

    @foreach($cards as $card)

        <div class="col-6 col-md-3">

            <div class="card shadow-sm h-100">

                <div class="card-body">

                    {{-- Card Title --}}
                    <small class="text-muted">
                        {{ $card['label'] }}
                    </small>


                    {{-- Card Value --}}
                    <h4 class="mt-2 mb-0 fw-bold {{ $card['color'] ?? '' }}">

                        {{ $card['value'] }}

                    </h4>


                    {{-- Additional Information --}}
                    @if(!empty($card['subtitle']))

                        <small class="text-muted d-block mt-2">

                            {{ $card['subtitle'] }}

                        </small>

                    @endif

                </div>

            </div>

        </div>

    @endforeach

</div>