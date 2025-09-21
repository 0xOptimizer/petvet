<!DOCTYPE html>
<html>
<head>
	@include('components.header')
	{{-- Including SweetAlert2 for notifications --}}
	<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
	{{-- Including Luxon for easy date/time formatting --}}
	<script src="https://cdnjs.cloudflare.com/ajax/libs/luxon/3.4.3/luxon.min.js"></script>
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
	.logo {
		max-width: 150px;
		margin-bottom: 20px;
	}
	.group-container {
		transition: opacity 0.3s ease-in-out;
	}
	.group-title-container {
		display: flex;
		align-items: center;
		margin-bottom: 1.5rem;
	}
	.group-title-container h4 {
		flex-grow: 1;
		margin: 0;
		text-align: center;
	}
	.loader-container {
		display: flex;
		justify-content: center;
		align-items: center;
		min-height: 150px;
	}
	.schedule-card {
		cursor: pointer;
	}
	.schedule-card:hover {
		background-color: #f8f9fa;
	}
	.is-own-listing {
		opacity: 0.65;
		background-color: #f8f9fa;
		border-left: 4px solid #6c757d;
	}
</style>
<body data-user-uuid="{{ Auth::user()->uuid }}">
	<div class="phone-container">
		{{-- Main Menu --}}
		<div class="group-container" data-group="main">
			<div class="text-center mb-5">
				<img src="{{ asset('images/logo.png') }}" alt="Logo" class="logo img-fluid mx-auto d-block">
				<h2 class="animate__animated animate__fadeInDown animate__durationExcluded" style="margin-top: -10px;">Pet Vet Superapp</h2>
				<p class="text-muted fs-6 animate__animated animate__fadeIn animate__delay-1s animate__durationExcluded">Hello, {{ Auth::user()->display_name }}!</p>
			</div>
			<form>
				<div class="d-grid gap-2 mb-3">
					<a href="{{ route('schedule') }}" class="portal-navigate-btn btn btn-primary btn-lg"><span style="font-size: 16px;">Schedule a Visit</span></a>
				</div>
				<div class="d-grid gap-2 mb-3">
					<button type="button" class="group-navigate-btn btn btn-outline-primary btn-lg" data-group="marketplace-main"><span style="font-size: 16px;">Marketplace</span></button>
				</div>
			</form>
			<div class="row text-center mb-3">
				<div class="col-4 d-grid">
					<button class="group-navigate-btn portal-navigate-sub-btn btn btn-outline-primary position-relative" type="button" data-group="my-schedules" style="font-size: 14px;">
						My Schedules
						<span id="schedules-badge" class="position-absolute translate-middle badge rounded-pill bg-secondary" style="display: none; top: 12px; right: -8px;">0</span>
					</button>
				</div>
				<div class="col-3 d-grid">
					<button class="group-navigate-btn portal-navigate-sub-btn btn btn-outline-primary position-relative" type="button" data-group="my-listings" style="font-size: 14px;">
						My Listings
						<span id="listings-badge" class="position-absolute translate-middle badge rounded-pill bg-secondary" style="display: none; top: 12px; right: -8px;">0</span>
					</button>
				</div>
				<div class="col-3 d-grid">
					<button class="group-navigate-btn portal-navigate-sub-btn btn btn-outline-primary position-relative" type="button" data-group="my-pets" style="font-size: 14px;">
						My Pets
						<span id="pets-badge" class="position-absolute translate-middle badge rounded-pill bg-secondary" style="display: none; top: 12px; right: -8px;">0</span>
					</button>
				</div>
				<div class="col-2 d-grid">
					<button class="group-navigate-btn portal-navigate-sub-btn btn btn-outline-primary" type="button" data-group="account-settings" title="Account Settings">
						<i class="bi bi-gear"></i>
					</button>
				</div>
			</div>
		</div>

		{{-- Public Marketplace Panel --}}
		<div class="group-container" data-group="marketplace-main" style="display: none;">
			<div class="group-title-container">
				<button class="group-navigate-btn btn btn-outline-primary btn-sm" type="button" data-group="main"><i class="bi bi-arrow-left"></i></button>
				<h4>Marketplace</h4>
			</div>
			<div class="d-grid gap-2 mb-3">
				<button type="button" class="group-navigate-btn btn btn-success btn-lg" data-group="add-listing">Create a New Listing</button>
			</div>
			<div class="d-grid gap-2" id="marketplace-container"></div>
		</div>

		{{-- My Listings Panel --}}
		<div class="group-container" data-group="my-listings" style="display: none;">
			<div class="group-title-container">
				<button class="group-navigate-btn btn btn-outline-primary btn-sm" type="button" data-group="main"><i class="bi bi-arrow-left"></i></button>
				<h4>My Listings</h4>
			</div>
			<div class="d-grid gap-2 mb-2">
				<button type="button" class="group-navigate-btn btn btn-success btn-lg" data-group="add-listing">Create New Listing</button>
			</div>
			<div class="d-grid gap-2" id="listings-container"></div>
		</div>

		{{-- Add Listing Panel --}}
		<div class="group-container" data-group="add-listing" style="display: none;">
			<div class="group-title-container">
				<button class="group-navigate-btn btn btn-outline-primary btn-sm" type="button" data-group="my-listings"><i class="bi bi-arrow-left"></i></button>
				<h4>Create a Listing</h4>
			</div>
			<form id="addListingForm" autocomplete="off">
				<div class="form-floating mb-3">
					<select class="form-select" id="listing-pet-uuid" required></select>
					<label for="listing-pet-uuid">Select a Pet to List</label>
				</div>
				<div class="form-check form-switch mb-3">
					<input class="form-check-input" type="checkbox" role="switch" id="listing-is-stud">
					<label class="form-check-label" for="listing-is-stud">This is a Stud Listing</label>
				</div>
				<div class="form-floating mb-3">
					<input type="number" step="0.01" class="form-control" id="listing-price" placeholder="Price">
					<label for="listing-price">Price (Optional)</label>
				</div>
				<div class="form-floating mb-3">
					<textarea class="form-control" id="listing-stud-terms" placeholder="Stud Terms" style="height: 100px"></textarea>
					<label for="listing-stud-terms">Stud Terms (if applicable)</label>
				</div>
				<hr>
				<p class="text-muted">Contact Information for the Listing</p>
				<div class="form-floating mb-3">
					<input type="text" class="form-control" id="listing-contact" placeholder="Contact Number" value="{{ Auth::user()->contact_number ?? '' }}" required>
					<label for="listing-contact">Contact Number</label>
				</div>
				<div class="form-floating mb-3">
					<input type="email" class="form-control" id="listing-email" placeholder="Email Address" value="{{ Auth::user()->email }}" required>
					<label for="listing-email">Email Address</label>
				</div>
				<div class="form-floating mb-3">
					<input type="text" class="form-control" id="listing-address" placeholder="Address" value="{{ Auth::user()->address }}" required>
					<label for="listing-address">Address / Area</label>
				</div>
				<div class="d-grid gap-2 mt-4">
					<button type="submit" id="submit-new-listing-btn" class="btn btn-primary btn-lg">
						<span class="spinner-border spinner-border-sm me-2" style="display: none;"></span>
						<span class="button-text">Create Listing</span>
					</button>
				</div>
			</form>
		</div>

		{{-- My Pets Panel --}}
		<div class="group-container" data-group="my-pets" style="display: none;">
			<div class="group-title-container">
				<button class="group-navigate-btn btn btn-outline-primary btn-sm" type="button" data-group="main"><i class="bi bi-arrow-left"></i></button>
				<h4>My Pets</h4>
			</div>
			<div class="d-grid gap-2 mb-2">
				<button type="button" class="group-navigate-btn btn btn-success btn-lg" data-group="add-pet">Add a New Pet</button>
			</div>
			<div class="d-grid gap-2" id="pets-container"></div>
		</div>
		
		{{-- Add a New Pet Panel --}}
		<div class="group-container" data-group="add-pet" style="display: none;">
			<div class="group-title-container">
				<button class="group-navigate-btn btn btn-outline-primary btn-sm" type="button" data-group="my-pets"><i class="bi bi-arrow-left"></i></button>
				<h4>Add a New Pet</h4>
			</div>
			<form id="addPetForm" autocomplete="off">
				<div class="row mb-3">
					<div class="form-floating col-12">
						<input type="text" class="form-control" id="add-pet-name" placeholder="Pet Name" required>
						<label for="add-pet-name" style="margin-left: 12px;">Pet Name</label>
					</div>
				</div>
				<div class="row mb-3">
					<div class="form-floating col-sm-4">
						<select class="form-select" id="add-pet-type" required><option value="Cat" selected>Cat</option><option value="Dog">Dog</option></select>
						<label for="add-pet-type" style="margin-left: 12px;">Pet Type</label>
					</div>
					<div class="form-floating col-sm-8">
						<input type="text" class="form-control" id="add-pet-breed" placeholder="Pet Breed">
						<label for="add-pet-breed" style="margin-left: 12px;">Pet Breed</label>
					</div>
				</div>
				<div class="row mb-4">
					<div class="form-floating col-sm-4">
						<select class="form-select" id="add-pet-gender" required><option value="Male" selected>Male</option><option value="Female">Female</option></select>
						<label for="add-pet-gender" style="margin-left: 12px;">Gender</label>
					</div>
					<div class="form-floating col-sm-4">
						<input type="text" class="form-control" id="add-pet-age" placeholder="Age">
						<label for="add-pet-age" style="margin-left: 12px;">Age</label>
					</div>
					<div class="form-floating col-sm-4">
						<input type="text" class="form-control" id="add-pet-weight" placeholder="Weight (kg)">
						<label for="add-pet-weight" style="margin-left: 12px;">Current Weight</label>
					</div>
				</div>
				<div class="d-grid gap-2 mt-4 mb-3">
					<button type="submit" id="submit-new-pet-btn" class="btn btn-primary btn-lg">
						<span class="spinner-border spinner-border-sm me-2" style="display: none;"></span>
						<span class="button-text">Add Pet</span>
					</button>
				</div>
			</form>
		</div>

		{{-- My Schedules Panel --}}
		<div class="group-container" data-group="my-schedules" style="display: none;">
			<div class="group-title-container">
				<button class="group-navigate-btn btn btn-outline-primary btn-sm" type="button" data-group="main"><i class="bi bi-arrow-left"></i></button>
				<h4>My Schedules</h4>
			</div>
			<div class="d-grid gap-2" id="schedules-container"></div>
		</div>

		{{-- Schedule Detail Panel --}}
		<div class="group-container" data-group="schedule-detail" style="display: none;">
			<div class="group-title-container">
				<button class="group-navigate-btn btn btn-outline-primary btn-sm" type="button" data-group="my-schedules"><i class="bi bi-arrow-left"></i></button>
				<h4>Schedule Details</h4>
			</div>
			<div id="schedule-detail-container"></div>
		</div>

		{{-- Account Settings Panel --}}
		<div class="group-container" data-group="account-settings" style="display: none;">
			<div class="group-title-container">
				<button class="group-navigate-btn btn btn-outline-primary btn-sm" type="button" data-group="main"><i class="bi bi-arrow-left"></i></button>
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
	const userUuid = $('body').data('user-uuid');
	let userPets = [];

	$.ajaxSetup({
		headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
	});

	// --- Helper Functions ---
	function sweetAlertStatusMessage(msg, icon) {
		return Swal.fire({ text: msg, icon: icon, heightAuto: false, confirmButtonText: `Okay` });
	}
	function switchGroup(targetGroup) {
		$('.group-container').hide();
		$(`.group-container[data-group="${targetGroup}"]`).css('opacity', 0).show().animate({ opacity: 1 }, 300);
	}
	function showLoader(container) {
		container.html(`<div class="loader-container"><div class="spinner-border text-primary"></div></div>`);
	}

	// --- Badge Update Function ---
	function updateDashboardBadges() {
		$.get(`/api/v1/schedules/user/${userUuid}`, function(schedules) {
			if(schedules.length > 0) {
				$('#schedules-badge').text(schedules.length).show();
				if (schedules.some(s => luxon.DateTime.fromISO(s.created_at).diffNow('hours').as('hours') > -24)) {
					$('#schedules-badge').removeClass('bg-secondary').addClass('bg-primary');
				}
			}
		});
		$.get(`/api/v1/marketplace/my-listings`, function(listings) {
			if(listings.length > 0) {
				$('#listings-badge').text(listings.length).show();
				if (listings.some(l => luxon.DateTime.fromISO(l.created_at).diffNow('hours').as('hours') > -24)) {
					$('#listings-badge').removeClass('bg-secondary').addClass('bg-primary');
				}
			}
		});
		$.get(`/api/v1/pets/user/${userUuid}`, function(pets) {
			if(pets.length > 0) {
				$('#pets-badge').text(pets.length).show();
			}
		});
	}

	// --- Data Loading & Populating Functions ---
	function loadMyPets(callback) {
		const container = $('#pets-container');
		showLoader(container);
		$.ajax({
			url: `/api/v1/pets/user/${userUuid}`,
			type: 'GET',
			success: function(pets) {
				userPets = pets;
				container.empty();
				if (pets.length === 0) {
					container.html('<div class="alert alert-info text-center">You have not added any pets yet.</div>');
				} else {
					pets.forEach(pet => {
						container.append(`<div class="card mb-2"><div class="card-body"><h5 class="card-title">${pet.name}</h5><h6 class="card-subtitle mb-2 text-muted">${pet.breed || pet.type}</h6></div></div>`);
					});
				}
				if (callback) callback();
			},
			error: () => container.html('<div class="alert alert-danger">Could not load your pets.</div>')
		});
	}

	function loadMySchedules() {
		const container = $('#schedules-container');
		showLoader(container);
		$.ajax({
			url: `/api/v1/schedules/user/${userUuid}`,
			type: 'GET',
			success: function(schedules) {
				container.empty();
				if (schedules.length === 0) {
					container.html('<div class="alert alert-info text-center">You have no upcoming schedules.</div>');
				} else {
					schedules.forEach(schedule => {
						const date = luxon.DateTime.fromISO(schedule.date).toFormat('MMMM dd, yyyy');
						const time = luxon.DateTime.fromSQL(schedule.time).toFormat('h:mm a');
						container.append(`<div class="card mb-2 schedule-card" data-schedule-uuid="${schedule.uuid}"><div class="card-body"><h5 class="card-title">${schedule.schedule_type}</h5><p class="card-text">${date} at ${time}</p></div></div>`);
					});
				}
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
			success: function(schedule) {
				const date = luxon.DateTime.fromISO(schedule.date).toFormat('MMMM dd, yyyy');
				const time = luxon.DateTime.fromSQL(schedule.time).toFormat('h:mm a');
				container.html(`<div class="card"><div class="card-header"><h4>${schedule.schedule_type}</h4></div><ul class="list-group list-group-flush"><li class="list-group-item"><strong>Date:</strong> ${date}</li><li class="list-group-item"><strong>Time:</strong> ${time}</li></ul></div>`);
			},
			error: () => container.html('<div class="alert alert-danger">Could not load schedule details.</div>')
		});
	}

	function loadMyListings() {
		const container = $('#listings-container');
		showLoader(container);
		$.ajax({
			url: `/api/v1/marketplace/my-listings`,
			type: 'GET',
			success: function(listings) {
				container.empty();
				if (listings.length === 0) {
					container.html('<div class="alert alert-info text-center">You have no active listings.</div>');
				} else {
					listings.forEach(listing => {
						const price = listing.price ? `₱${parseFloat(listing.price).toFixed(2)}` : 'Not for sale';
						const type = listing.is_a_stud ? 'Stud Service' : 'For Sale';
						container.append(`<div class="card mb-2"><div class="card-body"><h5 class="card-title">${type}</h5><p class="card-text">Pet UUID: ${listing.pet_uuid}</p><p class="card-text"><strong>Price:</strong> ${price}</p></div></div>`);
					});
				}
			},
			error: () => container.html('<div class="alert alert-danger">Could not load your listings.</div>')
		});
	}

	function loadMarketplaceListings() {
		const container = $('#marketplace-container');
		showLoader(container);
		$.ajax({
			url: `/api/v1/marketplace`,
			type: 'GET',
			success: function(response) {
				const listings = response.data;
				container.empty();
				if (!listings || listings.length === 0) {
					container.html('<div class="alert alert-info text-center">The marketplace is empty right now.</div>');
					return;
				}
				listings.forEach(listing => {
					const isOwn = listing.user_uuid === userUuid;
					const ownListingClass = isOwn ? 'is-own-listing' : '';
					const petName = listing.pet ? listing.pet.name : 'Unknown Pet';
					const ownerName = listing.user ? listing.user.display_name : 'Unknown Owner';
					const price = listing.price ? `₱${parseFloat(listing.price).toFixed(2)}` : 'N/A';
					const type = listing.is_a_stud ? 'Stud Service' : 'For Sale';
					container.append(`<div class="card mb-3 ${ownListingClass}"><div class="card-header d-flex justify-content-between"><strong>${petName}</strong><span class="badge bg-primary">${type}</span></div><div class="card-body"><p class="card-text mb-1"><strong>Price:</strong> ${price}</p><p class="card-text mb-1"><small class="text-muted">Listed by: ${ownerName}</small></p>${listing.is_a_stud && listing.stud_terms ? `<p class="card-text mt-2"><strong>Terms:</strong> ${listing.stud_terms}</p>` : ''}</div><div class="card-footer text-muted">Contact: ${listing.contact_number}${isOwn ? '<span class="badge bg-secondary float-end">Your Listing</span>' : ''}</div></div>`);
				});
			},
			error: () => container.html('<div class="alert alert-danger">Could not load marketplace listings.</div>')
		});
	}
	
	function populatePetSelect(selector) {
		const select = $(selector);
		select.empty().append('<option selected disabled value="">Loading pets...</option>');
		const populate = () => {
			select.empty().append('<option selected disabled value="">Choose a pet...</option>');
			if(userPets.length > 0) {
				userPets.forEach(pet => select.append(`<option value="${pet.uuid}">${pet.name}</option>`));
			} else {
				select.append('<option disabled>No pets found. Please add a pet first.</option>');
			}
		};
		if(userPets.length > 0) populate();
		else loadMyPets(populate);
	}

	// --- Event Handlers ---
	$('.group-navigate-btn').on('click', function() {
		const targetGroup = $(this).data('group');
		switchGroup(targetGroup);
		if (targetGroup === 'my-pets') loadMyPets();
		if (targetGroup === 'my-schedules') loadMySchedules();
		if (targetGroup === 'my-listings') loadMyListings();
		if (targetGroup === 'add-listing') populatePetSelect('#listing-pet-uuid');
		if (targetGroup === 'marketplace-main') loadMarketplaceListings();
	});

	$('#schedules-container').on('click', '.schedule-card', function() {
		loadScheduleDetail($(this).data('schedule-uuid'));
	});

	$('#addPetForm').on('submit', function(e) {
		e.preventDefault();
		const btn = $('#submit-new-pet-btn');
		const btnText = btn.find('.button-text');
		btn.prop('disabled', true).find('.spinner-border').show();
		btnText.text('Adding...');
		const petData = { user_uuid: userUuid, name: $('#add-pet-name').val(), type: $('#add-pet-type').val().toLowerCase(), breed: $('#add-pet-breed').val(), gender: $('#add-pet-gender').val().toLowerCase(), age: $('#add-pet-age').val(), weight: $('#add-pet-weight').val(), consultation_reason: "N/A" };
		$.ajax({
			url: '/api/v1/pets', type: 'POST', contentType: 'application/json', data: JSON.stringify(petData),
			success: function() {
				sweetAlertStatusMessage('Pet added successfully!', 'success').then(() => {
					$('#addPetForm')[0].reset();
					switchGroup('my-pets');
					loadMyPets();
				});
			},
			error: (xhr) => sweetAlertStatusMessage(Object.values(xhr.responseJSON.errors).flat().join('\n'), 'error'),
			complete: () => {
				btn.prop('disabled', false).find('.spinner-border').hide();
				btnText.text('Add Pet');
			}
		});
	});
	
	$('#addListingForm').on('submit', function(e) {
		e.preventDefault();
		const btn = $('#submit-new-listing-btn');
		const btnText = btn.find('.button-text');
		btn.prop('disabled', true).find('.spinner-border').show();
		btnText.text('Creating...');
		const listingData = { user_uuid: '{{ $user->uuid }}',pet_uuid: $('#listing-pet-uuid').val(), is_a_stud: $('#listing-is-stud').is(':checked'), price: $('#listing-price').val() || null, stud_terms: $('#listing-stud-terms').val(), contact_number: $('#listing-contact').val(), email: $('#listing-email').val(), address: $('#listing-address').val() };
		$.ajax({
			url: '/api/v1/marketplace', type: 'POST', contentType: 'application/json', data: JSON.stringify(listingData),
			success: function() {
				sweetAlertStatusMessage('Listing created successfully!', 'success').then(() => {
					$('#addListingForm')[0].reset();
					switchGroup('my-listings');
					loadMyListings();
				});
			},
			error: (xhr) => sweetAlertStatusMessage(Object.values(xhr.responseJSON.errors).flat().join('\n'), 'error'),
			complete: () => {
				btn.prop('disabled', false).find('.spinner-border').hide();
				btnText.text('Create Listing');
			}
		});
	});

	// Initial call to update badges when the page is ready
	updateDashboardBadges();
});
</script>
</html>