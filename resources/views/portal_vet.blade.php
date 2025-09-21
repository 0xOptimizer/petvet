<!DOCTYPE html>
<html>
<head>
	@include('components.header')
	{{-- Include SweetAlert2 for notifications --}}
	<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
	{{-- Include Luxon for easy date/time formatting --}}
	<script src="https://cdnjs.cloudflare.com/ajax/libs/luxon/3.4.3/luxon.min.js"></script>
	{{-- Include Chart.js for statistics --}}
	<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<style>
	.phone-container {
		max-width: 480px;
		margin: auto;
		padding: 20px;
		border: 1px solid #ddd;
		border-radius: 10px;
		box-shadow: 0 0 15px rgba(0,0,0,0.1);
		position: relative;
	}
	.logo { max-width: 150px; margin-bottom: 20px; }
	.group-container { transition: opacity 0.3s ease-in-out; }
	.group-title-container { display: flex; align-items: center; margin-bottom: 1.5rem; }
	.group-title-container h4 { flex-grow: 1; margin: 0; text-align: center; }
	.loader-container { display: flex; justify-content: center; align-items: center; min-height: 200px; }
	.schedule-card { cursor: pointer; }
	.schedule-card:hover { background-color: #f8f9fa; }
</style>
<body data-user-uuid="{{ Auth::user()->uuid }}">
	<div class="phone-container">
		{{-- Main Menu --}}
		<div class="group-container" data-group="main">
			<div class="text-center mb-5">
				<img src="{{ asset('images/logo.png') }}" alt="Logo" class="logo img-fluid mx-auto d-block">
				<h2 class="animate__animated animate__fadeInDown animate__durationExcluded" style="margin-top: -10px;">Vet Portal</h2>
				<p class="text-muted fs-6 animate__animated animate__fadeIn animate__delay-1s animate__durationExcluded">Hello, {{ Auth::user()->display_name }}!</p>
				<p class="text-muted fs-6 animate__animated animate__fadeIn animate__delay-2s animate__durationExcluded">Your address is {{ Auth::user()->address }}.</p>
			</div>
			<form>
				<div class="d-grid gap-2 mb-3">
					<button class="group-navigate-btn btn btn-primary btn-lg" type="button" data-group="all-schedules">All Schedules</button>
				</div>
				<div class="d-grid gap-2 mb-3">
					<button class="group-navigate-btn btn btn-outline-primary btn-lg" type="button" data-group="assign-schedules">Assign Availability</button>
				</div>
			</form>
			<div class="row text-center mb-3">
				<div class="col-10 d-grid">
					<button class="group-navigate-btn btn btn-outline-primary" type="button" data-group="statistics" style="font-size: 14px;">Statistics</button>
				</div>
				<div class="col-2 d-grid">
					<button class="group-navigate-btn btn btn-outline-primary" type="button" data-group="account-settings" title="Account Settings">
						<i class="bi bi-gear"></i>
					</button>
				</div>
			</div>
		</div>

		{{-- All Schedules Panel --}}
		<div class="group-container" data-group="all-schedules" style="display: none;">
			<div class="group-title-container">
				<button class="group-navigate-btn btn btn-outline-primary btn-sm" type="button" data-group="main" style="width: 50px;"><i class="bi bi-arrow-left"></i></button>
				<h4>All Schedules</h4>
			</div>
			<div class="d-grid gap-2" id="schedules-container"></div>
		</div>

		{{-- Schedule Detail Panel --}}
		<div class="group-container" data-group="schedule-detail" style="display: none;">
			<div class="group-title-container">
				<button class="group-navigate-btn btn btn-outline-primary btn-sm" type="button" data-group="all-schedules" style="width: 50px;"><i class="bi bi-arrow-left"></i></button>
				<h4>Schedule Details</h4>
			</div>
			<div id="schedule-detail-container"></div>
		</div>

		{{-- Assign Availability Panel --}}
		<div class="group-container" data-group="assign-schedules" style="display: none;">
			<div class="group-title-container">
				<button class="group-navigate-btn btn btn-outline-primary btn-sm" type="button" data-group="main" style="width: 50px;"><i class="bi bi-arrow-left"></i></button>
				<h4>Assign Availability</h4>
			</div>
			<form id="assignAvailabilityForm" autocomplete="off">
				<div class="form-floating mb-3">
					<input type="date" class="form-control" id="avail-date" value="{{ now()->toDateString() }}" required>
					<label for="avail-date">Date</label>
				</div>
				<div class="row">
					<div class="col-6">
						<div class="form-floating mb-3">
							<input type="time" class="form-control" id="avail-start-time" value="09:00" required>
							<label for="avail-start-time">Start Time</label>
						</div>
					</div>
					<div class="col-6">
						<div class="form-floating mb-3">
							<input type="time" class="form-control" id="avail-end-time" value="17:00" required>
							<label for="avail-end-time">End Time</label>
						</div>
					</div>
				</div>
				<div class="d-grid">
					<button type="submit" id="submit-availability-btn" class="btn btn-primary btn-lg">
						<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true" style="display: none;"></span>
						<span class="button-text">Set Availability</span>
					</button>
				</div>
			</form>
		</div>

		{{-- Statistics Panel (REVISED) --}}
		<div class="group-container" data-group="statistics" style="display: none;">
			<div class="group-title-container">
				<button class="group-navigate-btn btn btn-outline-primary btn-sm" type="button" data-group="main" style="width: 50px;"><i class="bi bi-arrow-left"></i></button>
				<h4>Statistics</h4>
			</div>
			<div id="stats-content">
				<div class="btn-group w-100 mb-4" role="group">
					<button type="button" class="stats-range-btn btn btn-primary" data-range="today">Today</button>
					<button type="button" class="stats-range-btn btn btn-outline-primary" data-range="week">Week</button>
					<button type="button" class="stats-range-btn btn btn-outline-primary" data-range="month">Month</button>
					<button type="button" class="stats-range-btn btn btn-outline-primary" data-range="total">Total</button>
				</div>
				<div class="row text-center mb-4">
					<div class="col-4">
						<div class="card h-100">
							<div class="card-body">
								<h5 class="card-title" id="stats-total-appointments">0</h5>
								<p class="card-text text-muted small">Total Appts.</p>
							</div>
						</div>
					</div>
					<div class="col-4">
						<div class="card h-100">
							<div class="card-body">
								<h5 class="card-title" id="stats-unique-clients">0</h5>
								<p class="card-text text-muted small">Unique Clients</p>
							</div>
						</div>
					</div>
					<div class="col-4">
						<div class="card h-100">
							<div class="card-body">
								<h5 class="card-title" id="stats-today-appointments">0</h5>
								<p class="card-text text-muted small">Appts. Today</p>
							</div>
						</div>
					</div>
				</div>
				<h5 class="text-center mb-3" id="bar-chart-title">Appointments</h5>
				<canvas id="appointmentsBarChart"></canvas>
			</div>
		</div>

		{{-- Account Settings Panel --}}
		<div class="group-container" data-group="account-settings" style="display: none;">
			<div class="group-title-container">
				<button class="group-navigate-btn btn btn-outline-primary btn-sm" type="button" data-group="main" style="width: 50px;"><i class="bi bi-arrow-left"></i></button>
				<h4>Account</h4>
			</div>
			<div class="d-grid gap-2">
				<a href="/logout" class="portal-navigate-btn btn btn-danger btn-lg">Logout</a>
			</div>
		</div>
	</div>
</body>
<script>
$(document).ready(function() {
	const vetUuid = $('body').data('user-uuid');
	let barChart;
	let allSchedulesData = null; // To store all schedule data

	$.ajaxSetup({
		headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
	});

	// --- Helper & Utility Functions ---
	function sweetAlertStatusMessage(title, icon) {
		Swal.fire({ title: title, icon: icon, heightAuto: false, confirmButtonText: `Okay` });
	}

	function switchGroup(targetGroup) {
		$('.group-container').each(function() {
			const group = $(this);
			group.data('group') === targetGroup ? group.css('opacity', 0).show().animate({ opacity: 1 }, 300) : group.hide();
		});
	}

	function showLoader(container) {
		container.html(`<div class="loader-container"><div class="spinner-border text-primary" role="status"></div></div>`);
	}

	// --- Data Loading Functions ---
	function loadAllSchedules() {
		const container = $('#schedules-container');
		showLoader(container);
		$.ajax({
			url: `/api/v1/schedules/vet/${vetUuid}`,
			type: 'GET',
			success: function(schedules) {
				container.empty();
				if (!schedules || schedules.length === 0) {
					container.html('<div class="alert alert-info">You have no upcoming schedules.</div>');
					return;
				}
				// Sort schedules by date
				schedules.sort((a, b) => new Date(a.date) - new Date(b.date));
				schedules.forEach(schedule => {
					const date = luxon.DateTime.fromISO(schedule.date).toFormat('MMMM dd, yyyy');
					const time = luxon.DateTime.fromSQL(schedule.time).toFormat('h:mm a');
					container.append(`
						<div class="card mb-2 schedule-card" data-schedule-uuid="${schedule.uuid}">
							<div class="card-body">
								<h5 class="card-title">${schedule.schedule_type}</h5>
								<p class="card-text">${date} at ${time}</p>
							</div>
						</div>
					`);
				});
			},
			error: () => container.html('<div class="alert alert-danger">Could not load schedules.</div>')
		});
	}

	function loadScheduleDetail(uuid) {
		switchGroup('schedule-detail');
		const container = $('#schedule-detail-container');
		showLoader(container);
		$.ajax({
			url: `/api/v1/schedules/${uuid}`,
			type: 'GET',
			success: function(schedule) {
				const date = luxon.DateTime.fromISO(schedule.date).toFormat('MMMM dd, yyyy');
				const time = luxon.DateTime.fromSQL(schedule.time).toFormat('h:mm a');
				container.html(`
					<div class="card">
						<div class="card-header"><h4>${schedule.schedule_type}</h4></div>
						<ul class="list-group list-group-flush">
							<li class="list-group-item"><strong>Date:</strong> ${date}</li>
							<li class="list-group-item"><strong>Time:</strong> ${time}</li>
							<li class="list-group-item"><strong>Client UUID:</strong> ${schedule.user_uuid}</li>
							<li class="list-group-item"><strong>Pet UUID:</strong> ${schedule.pet_uuid || 'N/A'}</li>
						</ul>
					</div>
				`);
			},
			error: () => container.html('<div class="alert alert-danger">Could not load schedule details.</div>')
		});
	}
	
	function initStatisticsPage() {
		const container = $('#stats-content');
		if (allSchedulesData === null) {
			showLoader(container);
			$.ajax({
				url: `/api/v1/schedules/vet/${vetUuid}`,
				type: 'GET',
				success: function(schedules) {
					allSchedulesData = schedules;
					container.parent().find('.loader-container').remove(); // Remove loader
					renderStatistics('today');
				},
				error: function() {
					container.parent().html('<div class="alert alert-danger">Could not load statistics data.</div>');
				}
			});
		} else {
			renderStatistics($('.stats-range-btn.btn-primary').data('range') || 'today');
		}
	}
	
	function renderStatistics(range = 'today') {
		if (allSchedulesData === null) return;
		const now = luxon.DateTime.now();
		let filteredSchedules = [];

		if (range === 'today') {
			filteredSchedules = allSchedulesData.filter(s => luxon.DateTime.fromISO(s.date).hasSame(now, 'day'));
		} else if (range === 'week') {
			filteredSchedules = allSchedulesData.filter(s => luxon.DateTime.fromISO(s.date).hasSame(now, 'week'));
		} else if (range === 'month') {
			filteredSchedules = allSchedulesData.filter(s => luxon.DateTime.fromISO(s.date).hasSame(now, 'month'));
		} else {
			filteredSchedules = allSchedulesData;
		}

		// Calculate stats
		const totalAppointments = filteredSchedules.length;
		const uniqueClients = new Set(filteredSchedules.map(s => s.user_uuid)).size;
		const todayAppointments = allSchedulesData.filter(s => luxon.DateTime.fromISO(s.date).hasSame(now, 'day')).length;

		$('#stats-total-appointments').text(totalAppointments);
		$('#stats-unique-clients').text(uniqueClients);
		$('#stats-today-appointments').text(todayAppointments);
		
		// Group data for the bar chart
		const appointmentsByDay = filteredSchedules.reduce((acc, schedule) => {
			const day = luxon.DateTime.fromISO(schedule.date).toFormat('LLL dd');
			acc[day] = (acc[day] || 0) + 1;
			return acc;
		}, {});
		
		const barChartLabels = Object.keys(appointmentsByDay);
		const barChartData = Object.values(appointmentsByDay);
		$('#bar-chart-title').text(`Appointments for this ${range}`);

		// Update Bar Chart
		const barCtx = document.getElementById('appointmentsBarChart').getContext('2d');
		if(barChart) barChart.destroy();
		barChart = new Chart(barCtx, {
			type: 'bar',
			data: {
				labels: barChartLabels,
				datasets: [{ label: '# of Appointments', data: barChartData, backgroundColor: 'rgba(0, 123, 255, 0.5)', borderColor: 'rgba(0, 123, 255, 1)', borderWidth: 1 }]
			},
			options: { scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } } }
		});
	}

	// --- Event Handlers ---
	$('.group-navigate-btn').on('click', function() {
		const targetGroup = $(this).data('group');
		switchGroup(targetGroup);

		if (targetGroup === 'all-schedules') loadAllSchedules();
		if (targetGroup === 'statistics') initStatisticsPage();
	});

	$('#schedules-container').on('click', '.schedule-card', function() {
		loadScheduleDetail($(this).data('schedule-uuid'));
	});
	
	$('#assignAvailabilityForm').on('submit', function(e) {
		e.preventDefault();
		const btn = $('#submit-availability-btn');
		btn.prop('disabled', true).find('.spinner-border').show();

		const availabilityData = {
			vet_uuid: vetUuid,
			date: $('#avail-date').val(),
			start_time: $('#avail-start-time').val(),
			end_time: $('#avail-end-time').val(),
		};
		
		$.ajax({
			url: '/api/v1/timetables',
			type: 'POST',
			contentType: 'application/json',
			data: JSON.stringify(availabilityData),
			success: () => sweetAlertStatusMessage('Availability set successfully!', 'success'),
			error: (xhr) => {
				const errors = xhr.responseJSON.errors;
				const message = errors ? Object.values(errors).flat().join('\n') : 'An error occurred.';
				sweetAlertStatusMessage(message, 'error');
			},
			complete: () => btn.prop('disabled', false).find('.spinner-border').hide()
		});
	});

	$('.stats-range-btn').on('click', function() {
		$('.stats-range-btn').removeClass('btn-primary').addClass('btn-outline-primary');
		$(this).removeClass('btn-outline-primary').addClass('btn-primary');
		renderStatistics($(this).data('range'));
	});
});
</script>
</html>