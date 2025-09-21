<!DOCTYPE html>

<html>
<head>
    @include('components.header')
</head>
<style>


</style>
<body>
    <div class="phone-container">
        <div class="group-container" data-group="main">
            <div class="text-center mb-5">
                <img src="{{ asset('images/prim-logo.png') }}" alt="Logo" class="logo img-fluid mx-auto d-block">
                <h2 class="text-gradient-primary animate__animated animate__fadeInDown animate__durationExcluded" style="margin-top: -10px;">CCA Leaderboard</h2>
                <p class="text-muted fs-6 animate__animated animate__fadeIn animate__delay-1s animate__durationExcluded">Sales & Graphs</p>
            </div>
            <form>
                <div class="d-grid gap-2 mb-3">
                    <button class="group-navigate-btn btn btn-primary btn-lg" type="button" data-group="create"><span style="font-size: 16px;"><i class="bi bi-feather"></i> Record a Sale</span></button>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-8">
                        <button class="group-navigate-btn btn btn-outline-primary btn-lg w-100" type="button" data-group="analytics"><span style="font-size: 16px;"><i class="bi bi-graph-up"></i> Analytics</span></button>
                    </div>
                    <div class="col-sm-4">
                        <button class="group-navigate-btn btn btn-outline-primary btn-lg w-100" type="button" data-group="history"><span style="font-size: 16px;"><i class="bi bi-clock-history"></i> History</span></button>
                    </div>
                </div>
            </form>
        </div>
        <div class="group-container" data-group="create" style="display: none;">
            <div class="mb-5">
                <button class="group-navigate-btn btn btn-outline-primary btn-sm" type="button" data-group="main" style="width: 50px;">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                    </svg>
                </button>
                <h4 class="text-center"><span class="text-gradient-primary">Record a Sale</span></h4>
            </div>
            <form id="registrationForm" autocomplete="off">
                <!-- Team Select -->
                <div class="form-floating mb-3">
                    <select class="create-sales-input team-select form-control" name="create-team" id="create-team">
                        <option value="default" selected hidden>Select</option>
                        <option value="extreme_aces">Extreme Aces</option>
                        <option value="unstoppable_closers">Unstoppable Closers</option>
                    </select>
                    <label for="create-team">Team</label>
                </div>

                <!-- Default Team -->
                <!-- <div class="member-select form-floating mb-3" data-team="default">
                    <select class="form-control" name="create-member" disabled>
                        <option value="">--</option>
                    </select>
                    <label for="create-member">Member</label>
                </div> -->

                <!-- Extreme Aces -->
                <!-- <div class="member-select form-floating mb-3" data-team="extreme_aces" style="display: none;">
                    <select class="form-control" name="create-member">
                        <option value="christine">1. Christine (Leader)</option>
                        <option value="angel">2. Angel</option>
                        <option value="hamil">3. Hamil</option>
                        <option value="ivan">4. Ivan</option>
                        <option value="miguel">5. Miguel</option>
                        <option value="raymond">6. Raymond</option>
                        <option value="stephany">7. Stephany</option>
                        <option value="zhyra">8. Zhyra</option>
                    </select>
                    <label for="create-member">Member</label>
                </div> -->

                <!-- Unstoppable Closers -->
                <!-- <div class="member-select form-floating mb-3" data-team="unstoppable_closers" style="display: none;">
                    <select class="form-control" name="create-member">
                        <option value="shayne">1. Shayne (Leader)</option>
                        <option value="albert">2. Albert</option>
                        <option value="alexis">3. Alexis</option>
                        <option value="allan">4. Allan</option>
                        <option value="harlene">5. Harlene</option>
                        <option value="jeffrey">6. Jeffrey</option>
                        <option value="john">7. John</option>
                        <option value="mark">8. Mark</option>
                        <option value="princess">9. Princess</option>
                        <option value="rose">10. Rose</option>
                    </select>
                    <label for="create-member">Member</label>
                </div> -->

                <!-- Type Select -->
                <div class="form-floating mb-3">
                    <select class="create-sales-input type-select form-control" name="create-type" id="create-type">
                        <option value="default" selected hidden>Select</option>
                        <option value="distributors">Distributors</option>
                        <option value="dealers">Dealers</option>
                        <option value="iagd">IAGD</option>
                        <option value="mainstream">Mainstream</option>
                        <option value="mk9">MK9 Business Unit</option>
                        <option value="mrh_/_f&b">MRH / F&B</option>
                        <option value="retail">Retail</option>
                        <option value="osd">OSD</option>
                    </select>
                    <label for="create-type">Type</label>
                </div>

                <!-- Sales Amount -->
                <div class="row">
                    <div class="form-floating col-sm-9 mb-3">
                        <input type="number" class="create-sales-input sales-amount form-control" step="0.01" id="create-sales_amount" autocomplete="new-password" placeholder="0.00" required>
                        <label for="create-sales_amount" style="margin-left: 12px;">Sales Amount</label>
                    </div>
                    <div class="form-floating col-sm-3 mb-3">
                        <select class="create-sales-input currency-select form-control" name="create-currency" id="create-currency">
                            <option value="php" selected>PHP</option>
                            <option value="usd" disabled>USD</option>
                            <option value="jpy" disabled>JPY</option>
                            <option value="cny" disabled>CNY</option>
                        </select>
                        <label for="create-currency" style="margin-left: 12px;">Currency</label>
                    </div>
                </div>

                <!-- Date -->
                <div class="row">
                    <div class="form-floating col-sm-9 mb-3"> 
                        <input type="date" class="create-sales-input sales-date form-control" id="create-date" value="{{ now()->toDateString() }}" required>
                        <label for="create-date" style="margin-left: 12px;">Date</label>
                    </div>
                    <div class="form-floating col-sm-3 mb-3">
                        <button type="button" class="sales-date-today-btn btn btn-outline-primary" style="height: 100%; width: 100%;">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6" style="margin-top: -4px; width: 24px; height: 24px;">
                                <path d="M12.75 12.75a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0ZM7.5 15.75a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5ZM8.25 17.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0ZM9.75 15.75a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5ZM10.5 17.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0ZM12 15.75a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5ZM12.75 17.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0ZM14.25 15.75a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5ZM15 17.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0ZM16.5 15.75a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5ZM15 12.75a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0ZM16.5 13.5a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Z" />
                                <path fill-rule="evenodd" d="M6.75 2.25A.75.75 0 0 1 7.5 3v1.5h9V3A.75.75 0 0 1 18 3v1.5h.75a3 3 0 0 1 3 3v11.25a3 3 0 0 1-3 3H5.25a3 3 0 0 1-3-3V7.5a3 3 0 0 1 3-3H6V3a.75.75 0 0 1 .75-.75Zm13.5 9a1.5 1.5 0 0 0-1.5-1.5H5.25a1.5 1.5 0 0 0-1.5 1.5v7.5a1.5 1.5 0 0 0 1.5 1.5h13.5a1.5 1.5 0 0 0 1.5-1.5v-7.5Z" clip-rule="evenodd" />
                            </svg>
                            Today
                        </button>
                    </div>
                </div>
                <!-- Submit Button -->
                <div class="d-grid gap-2 mb-3">
                    <button class="create_sales-btn btn btn-primary btn-lg" type="submit">Submit</button>
                </div>
                <hr class="mt-5 mb-3">
                <div class="text-center">
                    <h4 class="text-gradient-primary">
                        Latest Sales
                        <button type="button" class="refresh-latest-sales-btn btn btn-outline-primary">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                                <path fill-rule="evenodd" d="M4.755 10.059a7.5 7.5 0 0 1 12.548-3.364l1.903 1.903h-3.183a.75.75 0 1 0 0 1.5h4.992a.75.75 0 0 0 .75-.75V4.356a.75.75 0 0 0-1.5 0v3.18l-1.9-1.9A9 9 0 0 0 3.306 9.67a.75.75 0 1 0 1.45.388Zm15.408 3.352a.75.75 0 0 0-.919.53 7.5 7.5 0 0 1-12.548 3.364l-1.902-1.903h3.183a.75.75 0 0 0 0-1.5H2.984a.75.75 0 0 0-.75.75v4.992a.75.75 0 0 0 1.5 0v-3.18l1.9 1.9a9 9 0 0 0 15.059-4.035.75.75 0 0 0-.53-.918Z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </h4>
                    <div class="latest-sales-container mt-4"></div>
                </div>
            </form>
        </div>
        <div class="group-container" data-group="analytics" style="display: none;">
            <div class="mb-2">
                <button class="group-navigate-btn btn btn-outline-primary btn-sm" type="button" data-group="main" style="width: 50px;">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                    </svg>
                </button>
                <h4 class="text-center"><span class="text-gradient-primary">CCA Leaderboard</span></h4>
                <div class="btn-group d-flex mt-3" role="group">
                    <button type="button" class="subgroup-navigate-btn btn btn-primary w-100" data-group="range">Range</button>
                    <button type="button" class="subgroup-navigate-btn btn btn-outline-primary w-100" data-group="weekly">Weekly</button>
                    <button type="button" class="subgroup-navigate-btn btn btn-outline-primary w-100" data-group="monthly">Monthly</button>
                </div>
            </div>
            <div class="subgroup-container" data-group="range">
                <div class="mt-2 mb-2">
                    <div id="weeklyInputs">
                        <div class="row">
                            <div class="form-floating col-md-6 col-sm-12 mb-3">
                                <input type="date" class="form-control" id="startDate" value="{{ now()->subDays(7)->toDateString() }}">
                                <label for="startDate" style="margin-left: 12px;">From</label>
                            </div>
                            <div class="form-floating col-md-6 col-sm-12">
                                <input type="date" class="form-control" id="endDate" value="{{ now()->toDateString() }}">
                                <label for="endDate" style="margin-left: 12px;">To</label>
                            </div>
                            <div class="form-floating col-sm-12">
                                <select class="form-control" id="leaderboardMonthDate">
                                    @for ($i = 0; $i < 12; $i++)
                                        <option value="{{ now()->startOfYear()->addMonths($i)->format('Y-m') }}" {{ now()->format('Y-m') == now()->startOfYear()->addMonths($i)->format('Y-m') ? 'selected' : '' }}>
                                            {{ now()->startOfYear()->addMonths($i)->format('F Y') }}
                                        </option>
                                    @endfor
                                </select>
                                <label for="endDate" style="margin-left: 12px;">Leaderboard Month</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mt-2 mb-4">
                    <div id="weeklyButtons">
                        <div class="row">
                            <div class="col-sm-12 col-md-4">
                                <button type="button" class="generate-report-btn btn btn-outline-primary w-100" data-report="leaderboard"><i class="bi bi-file-earmark-arrow-down-fill"></i> Leaderboard</button>
                            </div>
                            <div class="col-sm-12 col-md-4">
                                <button type="button" class="generate-report-btn btn btn-outline-primary w-100" data-report="bar"><i class="bi bi-file-earmark-arrow-down-fill"></i> Bar Chart</button>
                            </div>
                            <div class="col-sm-12 col-md-4">
                                <button type="button" class="generate-report-btn btn btn-outline-primary w-100" data-report="pie"><i class="bi bi-file-earmark-arrow-down-fill"></i> Pie Graph</button>
                            </div>
                        </div>
                    </div>
                </div>
                <hr class="my-2">
                <div id="range-leaderboard-table-container" class="printable-container mt-4" data-report="leaderboard"></div>
                <div class="text-center">
                    <div class="printable-container" data-report="bar">
                        <canvas id="weekly-chart" width="400" height="200"></canvas>
                    </div>
                    <div class="printable-container" data-report="pie">
                        <h6 class="text-gradient-primary mt-5 mb-2">Extreme Aces' Contributions</h6>
                        <canvas id="extreme_aces-pie" width="400" height="200" class="mb-3"></canvas>
                        <div id="extreme_aces-sales-table" style="margin: 0 auto;"></div>
                        <hr class="my-2">
                        <h6 class="text-gradient-primary mt-5 mb-2">Unstoppable Closers' Contributions</h6>
                        <canvas id="unstoppable_closers-pie" width="400" height="200"></canvas>
                        <div id="unstoppable_closers-sales-table" style="margin: 0 auto;"></div>
                    </div>
                    <!-- <canvas id="radar-chart" width="400" height="300" class="mt-4"></canvas> -->
                </div>
                <hr class="mt-5 mb-3">
                <div class="row">
                    <div class="col-sm-12 text-center">
                        <button type="button" class="request-summary-btn btn btn-primary btn-lg w-100"><span style="font-size: 16px;"><i class="bi bi-stars" style="vertical-align: 0px;"></i> Request AI Suggestions</span></button>
                    </div>
                    <div class="col-sm-12 mt-3">
                        <span class="request-summary-container text-gradient-primary"></span>
                    </div>
                </div>
            </div>
            <div class="subgroup-container" data-group="monthly" style="display: none;">
                <div class="row">
                    <div class="form-floating col-md-4 col-sm-6 mb-3" style="margin: 0 auto;">
                        <input type="number" class="form-control" id="yearSelect" value="{{ now()->year }}">
                        <label for="yearSelect" style="margin-left: 12px;">Year</label>
                    </div>
                </div>
                <div>
                    <canvas id="monthly-chart" width="400" height="200"></canvas>
                </div>
            </div>
        </div>
        <div class="group-container" data-group="history" style="display: none;">
            <div class="mb-5">
                <button class="group-navigate-btn btn btn-outline-primary btn-sm" type="button" data-group="main" style="width: 50px;">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                    </svg>
                </button>
                <h4 class="text-center"><span class="text-gradient-primary">Sales History</span></h4>
                <div class="text-center mt-2">
                    <button type="button" class="refresh-latest-sales-btn btn btn-outline-primary">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                            <path fill-rule="evenodd" d="M4.755 10.059a7.5 7.5 0 0 1 12.548-3.364l1.903 1.903h-3.183a.75.75 0 1 0 0 1.5h4.992a.75.75 0 0 0 .75-.75V4.356a.75.75 0 0 0-1.5 0v3.18l-1.9-1.9A9 9 0 0 0 3.306 9.67a.75.75 0 1 0 1.45.388Zm15.408 3.352a.75.75 0 0 0-.919.53 7.5 7.5 0 0 1-12.548 3.364l-1.902-1.903h3.183a.75.75 0 0 0 0-1.5H2.984a.75.75 0 0 0-.75.75v4.992a.75.75 0 0 0 1.5 0v-3.18l1.9 1.9a9 9 0 0 0 15.059-4.035.75.75 0 0 0-.53-.918Z" clip-rule="evenodd" />
                        </svg>
                         Refresh Sales
                    </button>
                </div>
            </div>
            <div class="text-center">
                <div class="latest-sales-container mt-2"></div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editModalLabel">Edit Sales Entry</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="editSalesForm">
                        <div class="form-floating mb-3">
                            <select class="form-control" id="edit-team">
                                <option value="default" hidden>Select</option>
                                <option value="extreme_aces">Extreme Aces</option>
                                <option value="unstoppable_closers">Unstoppable Closers</option>
                            </select>
                            <label for="edit-team">Team</label>
                        </div>

                        <div class="form-floating mb-3">
                            <select class="edit-sales-input type-select form-control" name="edit-type" id="edit-type">
                                <option value="default" selected hidden>Select</option>
                                <option value="distributors">Distributors</option>
                                <option value="dealers">Dealers</option>
                                <option value="iagd">IAGD</option>
                                <option value="mainstream">Mainstream</option>
                                <option value="mk9">MK9 Business Unit</option>
                                <option value="mrh_/_f&b">MRH / F&B</option>
                                <option value="retail">Retail</option>
                                <option value="osd">OSD</option>
                            </select>
                            <label for="creeditate-type">Type</label>
                        </div>

                        <div class="form-floating mb-3">
                            <input type="number" class="form-control" id="edit-sales_amount" step="0.01" required>
                            <label for="edit-sales_amount">Sales Amount</label>
                        </div>

                        <div class="form-floating mb-3">
                            <select class="form-control" id="edit-currency">
                                <option value="php" selected>PHP</option>
                                <option value="usd" disabled>USD</option>
                                <option value="jpy" disabled>JPY</option>
                                <option value="cny" disabled>CNY</option>
                            </select>
                            <label for="edit-currency">Currency</label>
                        </div>

                        <div class="form-floating mb-3">
                            <input type="date" class="form-control" id="edit-date" required>
                            <label for="edit-date">Date</label>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger me-auto" id="deleteEntry" style="width: 50px;"><i class="bi bi-trash-fill"></i></button>
                    <button type="button" class="btn btn-primary" id="saveEdit" style="width: 225px;"><i class="bi bi-floppy2-fill"></i> Save Changes</button>
                </div>
            </div>
        </div>
    </div>
</body>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/luxon/3.4.3/luxon.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script>
$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});
var weeklyCtx = document.getElementById('weekly-chart').getContext('2d');
var weeklyChart = new Chart(weeklyCtx, {
    type: 'bar',
    data: {
        labels: [],
        datasets: [{
            label: 'Weekly Total Amount',
            data: [],
            backgroundColor: 'rgba(75, 192, 192, 0.2)',
            borderColor: 'rgba(75, 192, 192, 1)',
            borderWidth: 1
        }]
    }
});

var monthlyCtx = document.getElementById('monthly-chart').getContext('2d');
var monthlyChart = new Chart(monthlyCtx, {
    type: 'bar',
    data: {
        labels: [],
        datasets: [{
            label: 'Monthly Total Amount',
            data: [],
            backgroundColor: 'rgba(153, 102, 255, 0.2)',
            borderColor: 'rgba(153, 102, 255, 1)',
            borderWidth: 1
        }]
    }
});

// $('#teamSelect, #typeSelect, #startDate, #endDate, #yearSelect').on('change', function(){
// 	if ($('#typeSelect').val() === 'weekly') {
// 		$('#weeklyInputs').show();
// 		$('#monthlyInputs').hide();
// 	} else {
// 		$('#weeklyInputs').hide();
// 		$('#monthlyInputs').show();
// 	}
// 	fetchWeeklyChartData();
// 	fetchMonthlyChartData();
// });

let summary_start_date = '';
let summary_end_date = '';
let summary_sales_data = {};

let pieCharts = {};
let radarChartInstance = null;

function formatAmount(amount) {
    amount = Number(amount) || 0; // Ensure it's a number

    if (amount >= 1_000_000) return (amount / 1_000_000).toFixed(1) + "M";
    if (amount >= 1_000) return (amount / 1_000).toFixed(1) + "K";
    if (amount == 0) return "-";
    return amount.toFixed(1);
}

function fetchLeaderboardData() {
    const startDate = $('#startDate').val();
    const endDate = $('#endDate').val();
    const month = $('#leaderboardMonthDate').val();

    $('.request-summary-btn').prop('disabled', true);
    $('#range-leaderboard-table-container').html('');

    $.ajax({
        url: '{{ route("api.leaderboard.chart") }}',
        data: { 
            type: 'leaderboard',
            start_date: startDate,
            end_date: endDate,
            month_date: month
        },
        success: function(response) {
            if (!response || !Array.isArray(response.datasets)) {
                console.error("Invalid response format:", response);
                $('#range-leaderboard-table-container').html('<p>Error: No valid data found.</p>');
                return;
            }

            response.datasets.forEach(teamData => {
                if (!teamData.data || !Array.isArray(teamData.data)) {
                    console.warn("Skipping invalid team data:", teamData);
                    return;
                }

                let team = '';
                let team_name_a = '';
                let team_name_b = '';
                let team_logo = '';
                if (teamData.team == 'extreme_aces') {
                    team = 'Extreme Aces';
                    team_name_a = 'EXTREME';
                    team_name_b = 'ACES';
                    team_logo = '{{ asset('images/extreme_aces_logo.jpg') }}';
                } else if (teamData.team == 'unstoppable_closers') {
                    team = 'Unstoppable Closers';
                    team_name_a = 'UNSTOPPABLE';
                    team_name_b = 'CLOSERS';
                    team_logo = '{{ asset('images/unstoppable_closers_logo.jpg') }}';
                }

                let tableHtml = `
                    <div class="table-responsive mb-5" style="position: relative;">
                        <div class="d-flex justify-content-center align-items-center mb-3">
                            <img src="${team_logo}" alt="${team} logo" class="team-logo img-fluid rounded-circle" style="width: 100px; height: 100px; margin-right: 25px; z-index: 1;">
                            <div class="text-center" style="z-index: 1;">
                                <p class="team-name-a mb-0">${team_name_a}</p>
                                <p class="team-name-b mb-0">${team_name_b}</p>
                            </div>
                        </div>
                        <table class="table table-bordered mt-3">
                            <thead>
                                <tr>
                                    <th></th>
                                    ${Object.keys(teamData.data[0]).filter(k => k !== 'date').map(type => `<th>${type}</th>`).join('')}
                                </tr>
                            </thead>
                            <tbody>
                `;

                teamData.data.forEach(row => {
                    tableHtml += `
                        <tr>
                            <td>${row.date}</td>
                            ${Object.keys(row).filter(k => k !== 'date').map(type => `<td>${formatAmount(row[type] || 0)}</td>`).join('')}
                        </tr>
                    `;
                });

                tableHtml += `
                    <tr>
                        <td><b>Subtotal</b></td>
                        ${Object.keys(teamData.subtotals).map(type => `<td><b>${formatAmount(teamData.subtotals[type] || 0)}</b></td>`).join('')}
                    </tr>
                `;

                tableHtml += `
                    <tr class="grand-total">
                        <td colspan="${Object.keys(teamData.subtotals).length + 1}" class="text-center">
                            <b>₱${(+teamData.total || 0).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 })}</b>
                        </td>
                    </tr>
                    <tr class="grand-total">
                        <td colspan="${Object.keys(teamData.subtotals).length + 1}" class="text-center" style="font-size: 14px;">
                            <b>${teamData.month}</b>
                        </td>
                    </tr>
                `;

                tableHtml += `
                            </tbody>
                        </table>
                    </div>
                    <hr class="my-4 mb-5">
                `;

                $('#range-leaderboard-table-container').append(tableHtml);
            });

            $('.request-summary-btn').prop('disabled', false);
        }
    });
}

function fetchWeeklyChartData() {
    const startDate = $('#startDate').val();
    const endDate = $('#endDate').val();
    const team = $('#teamSelect').val();

    $('.request-summary-btn').prop('disabled', true);
    $('.request-summary-container').html('');

    $.ajax({
        url: '{{ route("api.leaderboard.chart") }}',
        data: { 
            type: 'weekly',
            team: team,
            start_date: startDate,
            end_date: endDate
        },
        success: function(response) {
            summary_start_date = startDate;
            summary_end_date = endDate;
            summary_sales_data = response.totalsByTeam;

            weeklyChart.data.labels = response.labels;
            weeklyChart.data.datasets = response.datasets;
            weeklyChart.update();

            updatePieCharts(response.totalsByTeam);
            // updateRadarChart(response.totalsByTeam);

            // $('.request-summary-btn').prop('disabled', false);
        }
    });
}

const pieChartTypeColors = {
    "Distributors": "#36A2EB",  // Blue
    "Dealers": "#FFCE56",       // Yellow
    "IAGD": "#4BC0C0",         // Teal
    "Mainstream": "#9966FF",    // Purple
    "MK9 Business Unit": "#FF9F40", // Orange
    "MRH / F&B": "#8D6E63",     // Brown
    "Retail": "#00A86B",        // Jade Green
    "OSD": "#ffcc00"           // Gold
};

function updatePieCharts(totalsByTeam) {
    Object.keys(totalsByTeam).forEach(team => {
        const teamData = totalsByTeam[team].types;
        const labels = Object.keys(teamData);
        const data = labels.map(type => teamData[type].total);
        const backgroundColors = labels.map(type => pieChartTypeColors[type] || "#CCCCCC");

        const ctx = document.getElementById(`${team}-pie`).getContext('2d');

        if (pieCharts[team]) {
            pieCharts[team].destroy();
        }

        pieCharts[team] = new Chart(ctx, {
            type: 'pie',
            data: {
                labels: labels,
                datasets: [{
                    data: data,
                    backgroundColor: backgroundColors
                }]
            },
            options: {
                plugins: {
                    datalabels: {
                        display: true,
                        color: '#000',
                        anchor: 'end',
                        align: 'top',
                        font: {
                            weight: 'bold',
                            size: 12
                        },
                        formatter: (value, context) => {
                            let dataset = context.chart.data.datasets[context.datasetIndex].data;
                            let total = dataset.reduce((sum, val) => sum + val, 0);
                            let percentage = ((value / total) * 100).toFixed(2);
                            return `${value.toFixed(2)} (${percentage}%)`;
                        }
                    }
                }
            }
        });

        updateSalesTable(team, labels, data);
    });
}

function updateSalesTable(team, labels, data) {
    const total = data.reduce((sum, val) => sum + val, 0);
    const tableContainer = $(`#${team}-sales-table`);
    tableContainer.empty();

    const table = $('<table>').addClass('sales-table table');
    const thead = $('<thead>').html('<tr><th>Sales Type</th><th>Amount</th><th>Percentage</th></tr>');
    table.append(thead);

    const tbody = $('<tbody>');
    let rows = labels.map((label, index) => {
        const percentage = ((data[index] / total) * 100).toFixed(2);
        return { label, amount: data[index].toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,'), percentage: parseFloat(percentage) };
    });
    
    rows.sort((a, b) => b.percentage - a.percentage);
    
    rows.forEach(row => {
        tbody.append(`<tr><td>${row.label}</td><td>${row.amount}</td><td>${row.percentage}%</td></tr>`);
    });

    table.append(tbody);
    tableContainer.append(table);
}

function updateRadarChart(totalsByTeam) {
    const labels = Object.keys(totalsByTeam["extreme_aces"].types);
    const dataExtremeAces = labels.map(type => totalsByTeam["extreme_aces"].types[type]?.total || 0);
    const dataUnstoppableClosers = labels.map(type => totalsByTeam["unstoppable_closers"].types[type]?.total || 0);

    const ctx = document.getElementById('radar-chart').getContext('2d');

    if (radarChartInstance) {
        radarChartInstance.destroy();
    }

    radarChartInstance = new Chart(ctx, {
        type: 'radar',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Extreme Aces',
                    data: dataExtremeAces,
                    backgroundColor: 'rgba(255, 99, 132, 0.2)',
                    borderColor: 'rgba(255, 99, 132, 1)',
                    borderWidth: 2
                },
                {
                    label: 'Unstoppable Closers',
                    data: dataUnstoppableClosers,
                    backgroundColor: 'rgba(54, 162, 235, 0.2)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 2
                }
            ]
        },
        options: {
            scales: { r: { beginAtZero: true } }
        }
    });
}

function fetchMonthlyChartData(){
	$.ajax({
		url: '{{ route("api.leaderboard.chart") }}',
		data: { 
			type: 'monthly',
			team: $('#teamSelect').val(),
			year: $('#yearSelect').val()
		},
		success: function(response){
			monthlyChart.data.labels = response.labels;
			monthlyChart.data.datasets = response.datasets;
			monthlyChart.update();
		}
	});
}

function fetchHighestMembers(){
	$.ajax({
		url: '{{ route("api.leaderboard.highest") }}',
		data: {
			team: $('#teamSelect').val()
		},
		success: function(response){
			var html = '';
			$.each(response, function(index, member){
				html += '<p>' + member.member + ' (' + member.total + ')</p>';
			});
			$('#highestMember').html(html);
		}
	});
}

function refreshLatestSalesContainer() {
	$('.latest-sales-container').html('<i class="spinner-border" style="opacity: 0.08; font-size: 16px; width: 124px; height: 124px;"></i>');
}

function requestAISuggestion() {
    
}

const unstoppable_closers_logo = "{{ asset('images/unstoppable_closers_logo.jpg') ?? '' }}";
const extreme_aces_logo = "{{ asset('images/extreme_aces_logo.jpg') ?? '' }}";
const default_logo = "{{ asset('images/default_logo.jpg') ?? '' }}";

function createTeamCard(id, teamName, salesType, duration, record, amount, currency) {
    const durationRelative = luxon.DateTime.fromFormat(duration, "yyyy-MM-dd", { zone: "utc" }).toRelative();
    let currencyReadable = '';
    if (currency == 'php') {
        currencyReadable = '₱';
    } else if (currency == 'usd') {
        currencyReadable = '$';
    } else if (currency == 'jpy') {
        currencyReadable = '¥';
    } else if (currency == 'cny') {
        currencyReadable = '¥';
    } else {
        currencyReadable = '₱';
    }
    
    let teamLogo = default_logo;
    let teamCardBackground = '';
    if (teamName === 'Extreme Aces') {
        teamLogo = extreme_aces_logo;
        teamCardBackground = 'card-bg-extreme_aces';
    } else if (teamName === 'Unstoppable Closers') {
        teamLogo = unstoppable_closers_logo;
        teamCardBackground = 'card-bg-unstoppable_closers';
    }

    const readableTypes = {
        'distributors': 'Distributors',
        'dealers': 'Dealers',
        'iagd': 'IAGD',
        'mainstream': 'Mainstream',
        'mk9': 'MK9 Business Unit',
        'mrh_/_f&b': 'MRH / F&B',
        'retail': 'Retail',
        'osd': 'OSD'
    };
    const readableAmount = parseFloat(amount).toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,');

    return $(`
        <div class="card ${teamCardBackground} px-3 py-2">
            <div class="card-content" style="display:flex;">
                <div class="col col-left" style="flex:1; display:flex; flex-direction:column;">
                    <div class="row" style="flex:1; display:flex; align-items:center; justify-content:center;">
                        <div class="team-name"><img class="rounded-circle" src="${teamLogo}" style="width: 24px; height: 24px; margin-right: 8px;"> <b>${teamName}</b></div>
                    </div>
                    <div class="row" style="flex:1; display:flex; align-items:center; justify-content:center;">
                        <div class="duration-sales-type" style="opacity: 0.85; font-size: 14px;"><b>${readableTypes[salesType]}</b> • ${durationRelative}</div>
                    </div>
                    <div class="row" style="flex:1; display:flex; align-items:center; justify-content:center;">
                        <div class="sales-date-record" style="opacity: 0.33; font-size: 8px;">ID: ${id} • DB Time: ${record}</div>
                    </div>
                </div>
                <div class="col col-right" style="flex:1; display:flex; align-items:center; justify-content:space-between;">
                    <div class="amount"><b>${currencyReadable}${readableAmount}</b></div>
                    <button type="button" class="edit-btn btn btn-sm btn-outline-primary" data-id="${id}" data-team="${teamName}" data-sales_type="${salesType}" data-amount="${amount}" data-currency="${currency}" data-date="${duration}">
                        <i class="bi bi-pencil-square"></i>
                    </button>
                </div>
            </div>
        </div>
    `);
}

function fetchLatestSales(page = 1, perPage = 5) {
    $.ajax({
        url: '{{ route("api.leaderboard.latest") }}',
        data: {
            page: page,
            per_page: perPage
        },
        success: function(response) {
            $('.latest-sales-container').html('');
            $.each(response, function(date, records) {
                const readableDate = luxon.DateTime.fromFormat(date, "yyyy-MM-dd", { zone: "utc" }).toFormat('MMMM dd, yyyy');
                $('.latest-sales-container').append(`<h5 class="text-gradient-primary mt-3">---- ${readableDate} ----</h5>`);
                $.each(records, function(index, record) {
                    $('.latest-sales-container').append(createTeamCard(record.id, record.team, record.type, record.date_added, record.created_at, record.amount, record.currency));
                });
            });
        }
    });
}
function generateTables(jsonData, containerId) {
    var container = $("#" + containerId);
    container.empty();

    Object.entries(jsonData.totalsByTeam).forEach(([teamKey, teamData]) => {
        var table = $("<table border='1'></table>");
        var thead = $("<thead></thead>");
        var tbody = $("<tbody></tbody>");
        
        var teamName = jsonData.datasets.find(d => d.label.toLowerCase().replace(/\s+/g, "_") === teamKey)?.label || teamKey;
        var titleRow = $("<tr><th colspan='" + (Object.keys(teamData.types).length + 1) + "'>" + teamName + " - Total: " + teamData.total.toFixed(2) + "</th></tr>");
        thead.append(titleRow);

        var headerRow = $("<tr><th>Sales Type</th></tr>");
        Object.keys(teamData.types).forEach(type => {
            headerRow.append("<th>" + type + "</th>");
        });
        thead.append(headerRow);

        var dataRow = $("<tr><td>Total</td></tr>");
        Object.values(teamData.types).forEach(typeData => {
            dataRow.append("<td>" + typeData.total.toFixed(2) + " (" + typeData.percentage.toFixed(2) + "%)</td>");
        });
        tbody.append(dataRow);

        table.append(thead).append(tbody);
        container.append(table);
    });
}
$(document).ready(function() {
    $('.create_sales-btn').on('click', function(e) {
        e.preventDefault();
        
        const _this = this;

        $(_this).prop('disabled', true);
        $(_this).html('<i class="spinner-border spinner-border-sm"></i>');

        const team = $('.team-select').val();
        const member = $(`.member-select[data-team="${team}"] select`).val();
        const type = $('.type-select').val();
        const currency = $('.currency-select').val();
        const amount = $('.sales-amount').val();
        const date = $('.sales-date').val();

        $('.create-sales-input').prop('disabled', true);

        $.ajax({
            url: "{{ route('api.leaderboard.store') }}",
            type: 'POST',
            data: JSON.stringify({
                team: team,
                member: member,
                type: type,
                amount: amount,
                date_added: date
            }),
            contentType: "application/json",
            dataType: "json",
            success: function (response, textStatus, xhr) {
                if (xhr.status === 201) {
                    let messageText = "Sales recorded!";
                    let messageIcon = "success";
                    sweetAlertStatusMessage(messageText, messageIcon);

                    refreshLatestSalesContainer();
                    fetchLatestSales(1);

                    setTimeout(function () {
                        $('.create-sales-input').val('');
                        $('.team-select').val('default');
                        $('.type-select').val('default');
                        $('.currency-select').val('php');
                        $('.create-sales-input').prop('disabled', false);
                        $(_this).prop('disabled', false);
                        $(_this).html('Submit');
                        // window.location.href = window.location.origin + '/login';
                    }, 333);
                } else {
                    let messageText = response.message || 'An error occurred';
                    let messageIcon = 'error';
                    sweetAlertStatusMessage(messageText, messageIcon);
                    $(_this).prop('disabled', false);
                    $(_this).html('Retry');
                }
            },
            error: function(jqXHR, textStatus, errorThrown) {
                let messageText = 'Failed to connect to servers. Please try again!';
                let messageIcon = 'warning';
                
                const response = jqXHR.responseJSON || {};
                
                if (jqXHR.status === 500) {
                    messageText = 'Server error. Please try again later.';
                } else if (jqXHR.status === 422 || jqXHR.status === 401) {
                    messageText = response.message || 'Please check your input and try again';
                    messageIcon = 'error';
                }
                
                if (!messageText && response.message) {
                    messageText = response.message;
                }

                sweetAlertStatusMessage(messageText, messageIcon);
                
                setTimeout(function() {
                    $(_this).prop('disabled', false);
                    $(_this).html('Retry');
                }, 750);
            }
        });
    });

    // $('.team-select').on('change', function() {
    //     const team = $(this).val();
    //     $('.member-select').hide();
    //     $(`.member-select[data-team="${team}"]`).show();
    // });

    $('.group-navigate-btn').on('click', function() {
        const group = $(this).data('group');

        if (group == 'analytics') {
            fetchLeaderboardData();
            fetchWeeklyChartData();
            fetchMonthlyChartData();
        } else if (group == 'create') {
            refreshLatestSalesContainer();
            fetchLatestSales(1, 1);
        } else if (group == 'history') {
            refreshLatestSalesContainer();
            fetchLatestSales(1, 50);
        }
    });

    $('.sales-date-today-btn').on('click', function() {
        let today = new Date().toISOString().split('T')[0];
        $(".sales-date").val(today);
    });

    $('#startDate, #endDate, #leaderboardMonthDate').on('change', function(){
        fetchLeaderboardData();
        fetchWeeklyChartData();
        fetchMonthlyChartData();
    });

    $('.refresh-latest-sales-btn').on('click', function() {
        _this = this;
        $(_this).prop('disabled', true);
        $(_this).html('<i class="spinner-border spinner-border-sm"></i>');

        refreshLatestSalesContainer();
        fetchLatestSales(1);

        setTimeout(function() {
            $(_this).prop('disabled', false);
            $(_this).html(`
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                    <path fill-rule="evenodd" d="M4.755 10.059a7.5 7.5 0 0 1 12.548-3.364l1.903 1.903h-3.183a.75.75 0 1 0 0 1.5h4.992a.75.75 0 0 0 .75-.75V4.356a.75.75 0 0 0-1.5 0v3.18l-1.9-1.9A9 9 0 0 0 3.306 9.67a.75.75 0 1 0 1.45.388Zm15.408 3.352a.75.75 0 0 0-.919.53 7.5 7.5 0 0 1-12.548 3.364l-1.902-1.903h3.183a.75.75 0 0 0 0-1.5H2.984a.75.75 0 0 0-.75.75v4.992a.75.75 0 0 0 1.5 0v-3.18l1.9 1.9a9 9 0 0 0 15.059-4.035.75.75 0 0 0-.53-.918Z" clip-rule="evenodd" />
                </svg>
            `)
        }, 1500);
    });

    $('.request-summary-btn').on('click', function() {
        _this = this;
        $(_this).prop('disabled', true);
        $(_this).html('<i class="spinner-border spinner-border-sm"></i>');

        $.ajax({
            url: '{{ route("api.ai.summary.request") }}',
            data: {
                start_date: summary_start_date,
                end_date: summary_end_date,
                sales_data: summary_sales_data
            },
            success: function(response) {
                $('.request-summary-container').html(response.choices.message.content);
                $(_this).prop('disabled', false);
                $(_this).html('<span style="font-size: 16px;"><i class="bi bi-stars" style="vertical-align: 0px;"></i> Request AI Suggestions</span>');
            },
            fail: function() {
                $(_this).prop('disabled', false);
                $(_this).html('<span style="font-size: 16px;"><i class="bi bi-stars" style="vertical-align: 0px;"></i> Request AI Suggestions</span>');
            }
        });
    });

    $(document).on('click', '.edit-btn', function() {
        const id = $(this).data('id');
        const team = $(this).data('team');
        const sales_type = $(this).data('sales_type');
        const amount = $(this).data('amount');
        let currency = $(this).data('currency');
        if (currency == 'NULL') {
            currency = 'php';
        }
        const date = $(this).data('date');

        console.log('id', id);
        console.log('team', team);
        console.log('sales_type', sales_type);
        console.log('amount', amount);
        console.log('currency', currency);
        console.log('date', date);

        let selected_team = '';
        if (team == 'Extreme Aces') {
            selected_team = 'extreme_aces';
        } else if (team == 'Unstoppable Closers') {
            selected_team = 'unstoppable_closers';
        }

        $('#edit-team').val(selected_team);
        $('#edit-type').val(sales_type);
        $('#edit-sales_amount').val(amount);
        $('#edit-currency').val(currency);
        $('#edit-date').val(date);

        $('#editModal').modal('show');

        $('#saveEdit').off('click').on('click', function() {
            _this = this;

            $(_this).prop('disabled', true);
            $(_this).html('<i class="spinner-border spinner-border-sm"></i>');    

            $.ajax({
                url: `{{ route("api.leaderboard.update", "") }}/${id}`,
                type: 'PUT',
                data: {
                    team: $('#edit-team').val(),
                    type: $('#edit-type').val(),
                    amount: $('#edit-sales_amount').val(),
                    currency: $('#edit-currency').val(),
                    date_added: $('#edit-date').val()
                },
                success: function(response) {
                    $(_this).html('<i class="bi bi-check2-circle"></i>');
                    setTimeout(function() {
                        $('#editModal').modal('hide');
                        fetchLatestSales();

                        $(_this).prop('disabled', false);
                        $(_this).html('<i class="bi bi-floppy2-fill"></i> Save Changes');
                    }, 750)
                },
                fail: function() {
                    $(_this).prop('disabled', false);
                    $(_this).html('<i class="bi bi-arrow-repeat"></i> Try Again');
                }
            });
        });

        $('#deleteEntry').off('click').on('click', function() {
            _this = this;

            $(_this).prop('disabled', true);
            $(_this).html('<i class="spinner-border spinner-border-sm"></i>');

            $.ajax({
                url: `{{ route("api.leaderboard.destroy", "") }}/${id}`,
                type: 'DELETE',
                success: function(response) {
                    $(_this).html('<i class="bi bi-check2-circle"></i>');
                    setTimeout(function() {
                        $('#editModal').modal('hide');
                        fetchLatestSales();

                        $(_this).prop('disabled', false);
                        $(_this).html('<i class="bi bi-trash-fill"></i>');
                    }, 750)
                },
                fail: function() {
                    $(_this).prop('disabled', false);
                    $(_this).html('<i class="bi bi-arrow-repeat"></i>');
                }
            });
        });
    });
    $('.subgroup-navigate-btn').on('click', function() {
        const subgroup = $(this).data('group');
        $('.subgroup-container').hide();
        $(`.subgroup-container[data-group="${subgroup}"]`).show();
        
        $('.subgroup-navigate-btn').removeClass('btn-primary').addClass('btn-outline-primary');
        $(this).removeClass('btn-outline-primary').addClass('btn-primary');
    });
    $(".generate-report-btn").on("click", function () {
        let reportType = $(this).data("report");
        let startDate = $("#startDate").val();
        let endDate = $("#endDate").val();

        if (!startDate || !endDate) {
            alert("Error: Start date or end date not found.");
            return;
        }

        let sanitizeFileName = (str) => str.replace(/[^\w\-]/g, "-");

        startDate = sanitizeFileName(startDate);
        endDate = sanitizeFileName(endDate);
        
        let randomHex = Math.floor(Math.random() * 0xFFFFFFFF).toString(16).padStart(8, "0");
        let fileName = `${reportType}_${startDate}_${endDate}_0x${randomHex}.png`;

        let targetElement = $(`.printable-container[data-report="${reportType}"]`);

        if (targetElement.length === 0) {
            alert("Error: No printable container found for this report.");
            return;
        }

        html2canvas(targetElement[0]).then((canvas) => {
            let link = document.createElement("a");
            link.href = canvas.toDataURL("image/png");
            link.download = fileName;
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        }).catch((error) => {
            console.error("Error generating image:", error);
            alert("An error occurred while generating the report.");
        });
    });
});
</script>
</html>