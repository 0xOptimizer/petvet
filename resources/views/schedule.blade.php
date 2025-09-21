<!DOCTYPE html>

<html>
<head>
	@include('components.header')
</head>
<style>
	.phone-container {
		max-width: 480px;
		margin: auto;
		padding: 20px;
		border: 1px solid #ddd;
		border-radius: 10px;
		box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
		position: relative;
		min-height: 500px;
	}
	.group-container {
		transition: opacity 0.3s ease-in-out;
	}
	.spinner-border-sm {
		width: 1rem;
		height: 1rem;
		border-width: .2em;
	}
	.loader-container {
		display: flex;
		justify-content: center;
		align-items: center;
		min-height: 300px;
	}
</style>
<body>
	<div class="phone-container">
		{{-- Hidden input to store the selected vet's UUID --}}
		<input type="hidden" id="selected-vet-uuid">

		{{-- Vet Selection Group (NEW) --}}
		<div class="group-container" data-group="vet_selection">
			<div class="mb-4">
				<h4 class="text-center">Choose a Veterinarian</h4>
			</div>
			<div id="vet-list-container">
				{{-- Loader --}}
				<div class="loader-container" id="vet-loader">
					<div class="spinner-border text-primary" role="status">
						<span class="visually-hidden">Loading...</span>
					</div>
				</div>
				{{-- Vet list will be populated here --}}
				<div class="list-group" id="vet-list"></div>
			</div>
			<div class="d-grid gap-2 mt-4 mb-3">
				<div class="row">
					<div class="form-floating col-sm-12 mb-3">
						<button id="vet-continue-btn" type="button" class="group-navigate-btn btn btn-primary btn-lg" data-group="schedule" style="width: 100%;" disabled>Continue</button>
					</div>
				</div>
			</div>
		</div>

		{{-- Schedule Date and Time Group --}}
		<div class="group-container" data-group="schedule" style="display: none;">
			<div class="mb-5">
				<h4 class="text-center">Set an Appointment</h4>
			</div>
			<form id="scheduleForm" autocomplete="off">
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
				<div class="row">
					<div class="form-floating col-sm-9 mb-3">
						<input type="time" class="create-sales-input sales-time form-control" id="create-time" value="{{ now()->format('H:00') }}" required>
						<label for="create-time" style="margin-left: 12px;">Time</label>
					</div>
					<div class="form-floating col-sm-3 mb-3">
						<button type="button" class="sales-time-now-btn btn btn-outline-primary" style="height: 100%; width: 100%;">
							<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6" style="margin-top: -4px; width: 24px; height: 24px;">
								<path d="M12 6.75a.75.75 0 0 1 .75.75v4.19l2.72 2.72a.75.75 0 0 1-1.06 1.06l-3-3A.75.75 0 0 1 11.25 12V7.5a.75.75 0 0 1 .75-.75Z" />
								<path fill-rule="evenodd" d="M12 3a9 9 0 1 0 0 18 9 9 0 0 0 0-18ZM4.5 12a7.5 7.5 0 1 1 15 0 7.5 7.5 0 0 1-15 0Z" clip-rule="evenodd" />
							</svg>
							Now
						</button>
					</div>
				</div>
				<div class="d-grid gap-2 mt-4 mb-3">
					<div class="row">
						<div class="form-floating col-sm-3 mb-3">
							<button type="button" class="group-navigate-btn btn btn-outline-primary btn-lg" data-group="vet_selection" style="height: 100%; width: 100%;">Back</button>
						</div>
						<div class="form-floating col-sm-9 mb-3">
							<button type="button" class="group-navigate-btn btn btn-primary btn-lg" data-group="fill_up_pet" style="height: 100%; width: 100%;">Continue</button>
						</div>
					</div>
				</div>
			</form>
		</div>

		{{-- Pet and Owner Details Group --}}
		<div class="group-container" data-group="fill_up_pet" style="display: none;">
			<div class="mb-5">
				<h4 class="text-center">Your Appointment</h4>
				<h6 id="appointment-date-display" class="text-center text-muted"></h6>
				<h6 id="appointment-time-display" class="text-center text-muted"></h6>
			</div>
			<form id="petDetailsForm" autocomplete="off">
				<div class="row mb-4">
					<div class="form-floating col-sm-8">
						<input type="text" class="form-control" id="pet-name" placeholder="Pet Name" required>
						<label for="pet-name" style="margin-left: 12px;">Pet Name</label>
					</div>
					<div class="form-floating col-sm-4">
						<button type="button" class="btn btn-outline-primary" style="height: 100%; width: 100%;">
							Choose Pet
						</button>
					</div>
				</div>
				<div class="row mb-3">
					<div class="form-floating col-sm-4">
						<select class="form-select" id="pet-type" required>
							<option value="Cat" selected>Cat</option>
							<option value="Dog">Dog</option>
						</select>
						<label for="pet-type" style="margin-left: 12px;">Pet Type</label>
					</div>
					<div class="form-floating col-sm-8">
						<input type="text" class="form-control" id="pet-breed" placeholder="Pet Breed">
						<label for="pet-breed" style="margin-left: 12px;">Pet Breed</label>
					</div>
				</div>
				<div class="row mb-4">
					<div class="form-floating col-sm-4">
						<select class="form-select" id="pet-gender" required>
							<option value="Male" selected>Male</option>
							<option value="Female">Female</option>
						</select>
						<label for="pet-gender" style="margin-left: 12px;">Gender</label>
					</div>
					<div class="form-floating col-sm-4">
						<input type="text" class="form-control" id="pet-age" placeholder="Age">
						<label for="pet-age" style="margin-left: 12px;">Age</label>
					</div>
					<div class="form-floating col-sm-4">
						<input type="text" class="form-control" id="pet-weight" placeholder="Weight (kg)">
						<label for="pet-weight" style="margin-left: 12px;">Current Weight</label>
					</div>
				</div>
				<div class="row mb-3">
					<div class="form-floating col-sm-12">
						<textarea class="form-control" id="consultation-reason" placeholder="Briefly describe the reason for your consultation" required style="height: 135px;"></textarea>
						<label for="consultation-reason" style="margin-left: 12px;">Please briefly describe the reason for consultation</label>
					</div>
				</div>
				<div class="row mb-3">
					<div class="form-floating col-sm-12">
						<textarea class="form-control" id="consultation-food" placeholder="What are you feeding your pet?"></textarea>
						<label for="consultation-food" style="margin-left: 12px;">What are you feeding your pet?</label>
					</div>
				</div>
				<div class="row mb-3">
					<div class="form-floating col-sm-12">
						<textarea class="form-control" id="consultation-medications" placeholder="Is your pet currently under any medications or vitamins?"></textarea>
						<label for="consultation-medications" style="margin-left: 12px;">Is your pet currently under any medications or vitamins?</label>
					</div>
				</div>
				<div class="d-grid gap-2 mt-4 mb-3">
					<div class="row">
						<div class="form-floating col-sm-3 mb-3">
							<button type="button" class="group-navigate-btn btn btn-outline-primary btn-lg" data-group="schedule" style="height: 100%; width: 100%;">Back</button>
						</div>
						<div class="form-floating col-sm-9 mb-3">
							<button type="submit" id="submit-appointment-btn" class="btn btn-primary btn-lg" style="height: 100%; width: 100%;">
								<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true" style="display: none;"></span>
								<span class="button-text">Submit</span>
							</button>
						</div>
					</div>
				</div>
			</form>
		</div>
	</div>
</body>
<script src="https://cdnjs.cloudflare.com/ajax/libs/luxon/3.4.3/luxon.min.js"></script>
<script>
	// SweetAlert Global Function
	function sweetAlertStatusMessage(messageText, messageIcon) {
		return Swal.fire({
			text: `${messageText}`,
			icon: `${messageIcon}`,
			heightAuto: false,
			buttonsStyling: false,
			customClass: {
				confirmButton: "btn btn-primary me-2",
			},
			confirmButtonText: `Okay`,
		});
	}

	$(document).ready(function() {
		$.ajaxSetup({
			headers: {
				'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
			}
		});

		// --- Helper Functions ---
		function switchGroup(targetGroup) {
			$('.group-container').each(function() {
				const group = $(this);
				if (group.data('group') === targetGroup) {
					group.css('opacity', 0).show().animate({ opacity: 1 }, 300);
				} else {
					group.hide();
				}
			});
		}
		
		function updateAppointmentDisplay() {
			const dateValue = $('#create-date').val();
			const timeValue = $('#create-time').val();

			if (dateValue && timeValue) {
				const date = luxon.DateTime.fromISO(dateValue);
				const time = luxon.DateTime.fromISO(dateValue + 'T' + timeValue);
				
				$('#appointment-date-display').text(date.toFormat('MMMM dd, yyyy'));
				$('#appointment-time-display').text(time.toFormat('h:mm a') + ' - ' + time.plus({ minutes: 30 }).toFormat('h:mm a'));
			}
		}

		function loadVets(latitude, longitude) {
			$.ajax({
				url: `/api/v1/vets/closest?lat=${latitude}&lon=${longitude}`,
				type: 'GET',
				success: function(vets) {
					const vetList = $('#vet-list');
					vetList.empty();
					$('#vet-loader').hide();

					if (vets.length === 0) {
						vetList.html('<p class="text-center text-muted">No veterinarians found nearby.</p>');
						return;
					}

					vets.forEach(vet => {
						const distance = parseFloat(vet.distance).toFixed(2);
						const vetElement = `
							<a href="#" class="list-group-item list-group-item-action" data-uuid="${vet.uuid}">
								<div class="d-flex w-100 justify-content-between">
									<h5 class="mb-1">${vet.display_name}</h5>
									<small>${distance} km away</small>
								</div>
								<p class="mb-1">${vet.address}</p>
							</a>
						`;
						vetList.append(vetElement);
					});
				},
				error: function() {
					$('#vet-loader').hide();
					$('#vet-list').html('<p class="text-center text-danger">Could not load veterinarians. Please try again later.</p>');
				}
			});
		}

		// --- Geolocation and Initial Load ---
		if (navigator.geolocation) {
			navigator.geolocation.getCurrentPosition(
				(position) => {
					const { latitude, longitude } = position.coords;
					loadVets(latitude, longitude);
				},
				(error) => {
					$('#vet-loader').hide();
					$('#vet-list').html('<p class="text-center text-danger">Could not get your location. Please enable location services in your browser.</p>');
					sweetAlertStatusMessage('Location access denied. Please enable it to find nearby vets.', 'warning');
				}
			);
		} else {
			sweetAlertStatusMessage('Geolocation is not supported by this browser.', 'error');
		}

		// --- Event Handlers ---
		// Vet selection
		$('#vet-list').on('click', '.list-group-item', function(e) {
			e.preventDefault();
			const selectedVet = $(this);

			// Update UI
			$('.list-group-item').removeClass('active');
			selectedVet.addClass('active');

			// Store UUID and enable continue button
			$('#selected-vet-uuid').val(selectedVet.data('uuid'));
			$('#vet-continue-btn').prop('disabled', false);
		});

		$('.group-navigate-btn').on('click', function() {
			const targetGroup = $(this).data('group');
			if (targetGroup === 'fill_up_pet') {
				updateAppointmentDisplay();
			}
			switchGroup(targetGroup);
		});

		$('.sales-date-today-btn').on('click', function() {
			const today = new Date().toISOString().split('T')[0];
			$('#create-date').val(today);
		});

		$('.sales-time-now-btn').on('click', function() {
			const now = new Date();
			const hours = String(now.getHours()).padStart(2, '0');
			const minutes = String(now.getMinutes()).padStart(2, '0');
			$('#create-time').val(`${hours}:${minutes}`);
		});

		$('#petDetailsForm').on('submit', function(e) {
			e.preventDefault();

			const submitButton = $('#submit-appointment-btn');
			const spinner = submitButton.find('.spinner-border');
			const buttonText = submitButton.find('.button-text');

			submitButton.prop('disabled', true);
			spinner.show();
			buttonText.text('Submitting...');

			const appointmentData = {
				vet_uuid: $('#selected-vet-uuid').val(), // Use the selected vet's UUID
				user_uuid: '{{ $user->uuid }}',
				date: $('#create-date').val(),
				time: $('#create-time').val(),
				schedule_type: 'Consultation',
				pet: {
					name: $('#pet-name').val(),
					type: $('#pet-type').val(),
					breed: $('#pet-breed').val(),
					gender: $('#pet-gender').val(),
					age: $('#pet-age').val(),
					weight: $('#pet-weight').val(),
					consultation_reason: $('#consultation-reason').val(),
					consultation_food: $('#consultation-food').val(),
					consultation_medications: $('#consultation-medications').val()
				}
			};

			$.ajax({
				url: '/api/v1/schedules',
				type: 'POST',
				contentType: 'application/json',
				data: JSON.stringify(appointmentData),
				success: function(response) {
					sweetAlertStatusMessage('Appointment set successfully!', 'success').then(() => {
                        window.location.href = '/portal';
					});
				},
				error: function(xhr) {
					const errors = xhr.responseJSON.errors;
					let errorMessage = 'An error occurred. Please check your input.';
					if (errors) {
						errorMessage = Object.values(errors).flat().join('\n');
					}
					sweetAlertStatusMessage(errorMessage, 'error');
				},
				complete: function() {
					submitButton.prop('disabled', false);
					spinner.hide();
					buttonText.text('Submit');
				}
			});
		});
	});
</script>
</html>