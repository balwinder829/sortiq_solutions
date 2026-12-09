{{-- =====================================================
     SALES STAFF WISE ANALYTICS
====================================================== --}}

<div class="mt-5">

    {{-- Table Heading --}}
    <div class="row mb-3 align-items-center">

        <div class="col-md-7">

            <h5 class="mb-0">
                {{ $tableTitle }}
            </h5>

        </div>

        <div class="col-md-5 text-md-end">

            <span class="text-muted">
                Total Sales Staff:
            </span>

            <span class="fw-bold">
                {{ number_format($staffSummary->total_staff) }}
            </span>

            <span class="mx-2">|</span>

            <span class="text-muted">
                Assigned Staff:
            </span>

            <span class="fw-bold text-primary">
                {{ number_format($staffSummary->assigned_staff) }}
            </span>

        </div>

    </div>


    {{-- =====================================================
         SALES STAFF TABLE
    ====================================================== --}}

    <div class="table-responsive">

        <table class="table table-bordered table-striped"
               id="{{ $tableId }}"
               width="100%">

            <thead>

                {{-- Group Headings --}}
                <tr>

                    <th rowspan="2">#</th>

                    <th rowspan="2">Sales Staff</th>

                    <th colspan="7"
                        class="text-center analytics-session-heading">

                        Selected Session

                    </th>

                    <th colspan="7"
                        class="text-center analytics-overall-heading">

                        Overall Performance

                    </th>

                </tr>


                {{-- Column Headings --}}
                <tr>

                    {{-- Selected Session --}}

                    <th>Assigned</th>

                    <th>Active</th>

                    <th>Registered</th>

                    <th>Not Registered</th>

                    <th>Closed</th>

                    <th>Pending</th>

                    <th>Success Rate</th>


                    {{-- Overall Performance --}}

                    <th>Assigned</th>

                    <th>Active</th>

                    <th>Registered</th>

                    <th>Not Registered</th>

                    <th>Closed</th>

                    <th>Pending</th>

                    <th>Success Rate</th>

                </tr>

            </thead>


            <tbody>

                @foreach($staffRecords as $staff)

                    <tr>

                        {{-- Serial Number --}}
                        <td>
                            {{ $loop->iteration }}
                        </td>


                        {{-- Sales Staff Name --}}
                        <td>
                            {{ $staff->name }}
                        </td>


                        {{-- =====================================================
                             SELECTED SESSION AND OVERALL PERFORMANCE
                        ====================================================== --}}

                        @foreach(['', 'overall_'] as $prefix)

                            {{-- Assigned --}}
                            <td class="text-center"
                                data-order="{{ $staff->{$prefix . 'assigned'} }}">

                                <span class="badge bg-primary">

                                    {{ number_format($staff->{$prefix . 'assigned'}) }}

                                </span>

                            </td>


                            {{-- Active --}}
                            <td class="text-center"
                                data-order="{{ $staff->{$prefix . 'active'} }}">

                                <span class="badge bg-info">

                                    {{ number_format($staff->{$prefix . 'active'}) }}

                                </span>

                            </td>


                            {{-- Registered --}}
                            <td class="text-center"
                                data-order="{{ $staff->{$prefix . 'registered'} }}">

                                <span class="badge bg-success">

                                    {{ number_format($staff->{$prefix . 'registered'}) }}

                                </span>

                            </td>


                            {{-- Not Registered --}}
                            <td class="text-center"
                                data-order="{{ $staff->{$prefix . 'not_registered'} }}">

                                <span class="badge bg-danger">

                                    {{ number_format($staff->{$prefix . 'not_registered'}) }}

                                </span>

                            </td>


                            {{-- Closed --}}
                            <td class="text-center"
                                data-order="{{ $staff->{$prefix . 'closed'} }}">

                                <span class="badge bg-danger">

                                    {{ number_format($staff->{$prefix . 'closed'}) }}

                                </span>

                            </td>


                            {{-- Pending --}}
                            <td class="text-center"
                                data-order="{{ $staff->{$prefix . 'pending'} }}">

                                <span class="badge bg-warning text-dark">

                                    {{ number_format($staff->{$prefix . 'pending'}) }}

                                </span>

                            </td>


                            {{-- Success Rate --}}
                            <td class="text-center"
                                data-order="{{ $staff->{$prefix . 'assigned'} > 0 ? $staff->{$prefix . 'success_rate'} : -1 }}">

                                @if($staff->{$prefix . 'assigned'} > 0)

                                    <span class="badge {{ $staff->{$prefix . 'success_rate'} > 0 ? 'bg-success' : 'bg-secondary' }}">

                                        {{ number_format($staff->{$prefix . 'success_rate'}, 2) }}%

                                    </span>

                                @else

                                    <span class="text-muted">—</span>

                                @endif

                            </td>

                        @endforeach

                    </tr>

                @endforeach

            </tbody>


            {{-- =====================================================
                 GRAND TOTAL
            ====================================================== --}}

            <tfoot>

                <tr class="fw-bold">

                    <th></th>

                    <th>Grand Total</th>


                    {{-- Selected Session and Overall Totals --}}

                    @foreach(['', 'overall_'] as $prefix)

                        {{-- Assigned --}}
                        <th class="text-center text-primary">

                            {{ number_format($staffSummary->{$prefix . 'assigned'}) }}

                        </th>


                        {{-- Active --}}
                        <th class="text-center text-info">

                            {{ number_format($staffSummary->{$prefix . 'active'}) }}

                        </th>


                        {{-- Registered --}}
                        <th class="text-center text-success">

                            {{ number_format($staffSummary->{$prefix . 'registered'}) }}

                        </th>


                        {{-- Not Registered --}}
                        <th class="text-center text-danger">

                            {{ number_format($staffSummary->{$prefix . 'not_registered'}) }}

                        </th>


                        {{-- Closed --}}
                        <th class="text-center text-danger">

                            {{ number_format($staffSummary->{$prefix . 'closed'}) }}

                        </th>


                        {{-- Pending --}}
                        <th class="text-center text-warning">

                            {{ number_format($staffSummary->{$prefix . 'pending'}) }}

                        </th>


                        {{-- Success Rate --}}
                        <th class="text-center text-success">

                            @if($staffSummary->{$prefix . 'assigned'} > 0)

                                {{ number_format($staffSummary->{$prefix . 'success_rate'}, 2) }}%

                            @else

                                <span class="text-muted">—</span>

                            @endif

                        </th>

                    @endforeach

                </tr>

            </tfoot>

        </table>

    </div>

</div>