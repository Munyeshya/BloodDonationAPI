<?php
$baseUrl = ((isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? 'https' : 'http')
    . '://' . $_SERVER['HTTP_HOST']
    . rtrim(dirname($_SERVER['PHP_SELF']), '/\\');

$apiUrl = $baseUrl . '/api.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blood Donation Web App</title>
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Crect width='100' height='100' rx='20' fill='%23b91c1c'/%3E%3Cpath d='M50 18 C50 18, 28 44, 28 58 a22 22 0 0 0 44 0 C72 44, 50 18, 50 18z' fill='white'/%3E%3C/svg%3E">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-danger shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">Blood Donation Web App</a>
        <div class="d-flex gap-2">
            <a href="index.php" class="btn btn-outline-light btn-sm">API Docs</a>
            <button class="btn btn-light btn-sm" onclick="loadDonors()">Refresh</button>
        </div>
    </div>
</nav>

<section class="py-5 text-white" style="background: linear-gradient(135deg, #7f1d1d, #dc2626);">
    <div class="container">
        <h1 class="display-6 fw-bold mb-3">Donor Management Interface</h1>
        <p class="lead mb-0">A real UI connected to the Blood Donation API for registration, filtering, emergency listing, and deletion.</p>
    </div>
</section>

<div class="container py-5">

    <div id="alertBox"></div>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-danger text-white">
                    <h5 class="mb-0">Register Donor</h5>
                </div>
                <div class="card-body">
                    <form id="donorForm">
                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" class="form-control" id="name" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Blood Type</label>
                            <select class="form-select" id="blood_type" required>
                                <option value="">Select blood type</option>
                                <option>O+</option>
                                <option>O-</option>
                                <option>A+</option>
                                <option>A-</option>
                                <option>B+</option>
                                <option>B-</option>
                                <option>AB+</option>
                                <option>AB-</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">City</label>
                            <input type="text" class="form-control" id="city" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Phone</label>
                            <input type="text" class="form-control" id="phone" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Last Donation Date</label>
                            <input type="date" class="form-control" id="last_donation_date" required>
                        </div>

                        <button type="submit" class="btn btn-danger w-100">Register Donor</button>
                    </form>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0">Filter & Actions</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Filter by Blood Type</label>
                        <select class="form-select" id="filterBloodType">
                            <option value="">All blood types</option>
                            <option>O+</option>
                            <option>O-</option>
                            <option>A+</option>
                            <option>A-</option>
                            <option>B+</option>
                            <option>B-</option>
                            <option>AB+</option>
                            <option>AB-</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Filter by City</label>
                        <input type="text" class="form-control" id="filterCity" placeholder="e.g. Kigali">
                    </div>

                    <div class="d-grid gap-2">
                        <button class="btn btn-outline-danger" onclick="applyFilters()">Apply Filters</button>
                        <button class="btn btn-outline-dark" onclick="loadEmergencyDonors()">Show Emergency Donors</button>
                        <button class="btn btn-outline-secondary" onclick="resetFilters()">Reset</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-0 fw-bold">Donors List</h5>
                        <small class="text-muted" id="listLabel">Showing all donors</small>
                    </div>
                    <span class="badge text-bg-danger" id="donorCount">0 donors</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Blood Type</th>
                                    <th>City</th>
                                    <th>Phone</th>
                                    <th>Last Donation</th>
                                    <th width="100">Action</th>
                                </tr>
                            </thead>
                            <tbody id="donorsTableBody">
                                <tr>
                                    <td colspan="7" class="text-center py-4 text-muted">Loading donors...</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
const apiUrl = <?= json_encode($apiUrl) ?>;

function showAlert(message, type = 'success') {
    document.getElementById('alertBox').innerHTML = `
        <div class="alert alert-${type} alert-dismissible fade show" role="alert">
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    `;
}

function formatCount(count) {
    return `${count} donor${count === 1 ? '' : 's'}`;
}

function renderTable(donors, label = 'Showing all donors') {
    const tbody = document.getElementById('donorsTableBody');
    const donorCount = document.getElementById('donorCount');
    const listLabel = document.getElementById('listLabel');

    listLabel.textContent = label;
    donorCount.textContent = formatCount(donors.length);

    if (!donors.length) {
        tbody.innerHTML = `
            <tr>
                <td colspan="7" class="text-center py-4 text-muted">No donors found.</td>
            </tr>
        `;
        return;
    }

    tbody.innerHTML = donors.map(donor => `
        <tr>
            <td>${donor.id}</td>
            <td>${donor.name}</td>
            <td><span class="badge text-bg-danger">${donor.blood_type}</span></td>
            <td>${donor.city}</td>
            <td>${donor.phone}</td>
            <td>${donor.last_donation_date}</td>
            <td>
                <button class="btn btn-sm btn-outline-danger" onclick="deleteDonor(${donor.id})">
                    Delete
                </button>
            </td>
        </tr>
    `).join('');
}

async function loadDonors() {
    try {
        const response = await fetch(`${apiUrl}?endpoint=donors`);
        const result = await response.json();
        if (result.success) {
            renderTable(result.data, 'Showing all donors');
        } else {
            showAlert(result.message || 'Failed to fetch donors.', 'danger');
        }
    } catch (error) {
        showAlert('Could not connect to the API.', 'danger');
    }
}

async function applyFilters() {
    const bloodType = document.getElementById('filterBloodType').value.trim();
    const city = document.getElementById('filterCity').value.trim();

    const params = new URLSearchParams();
    params.append('endpoint', 'donors');
    if (bloodType) params.append('blood_type', bloodType);
    if (city) params.append('city', city);

    try {
        const response = await fetch(`${apiUrl}?${params.toString()}`);
        const result = await response.json();
        if (result.success) {
            let label = 'Filtered donors';
            if (bloodType && city) label = `Filtered by blood type ${bloodType} and city ${city}`;
            else if (bloodType) label = `Filtered by blood type ${bloodType}`;
            else if (city) label = `Filtered by city ${city}`;
            renderTable(result.data, label);
        } else {
            showAlert(result.message || 'Failed to apply filters.', 'danger');
        }
    } catch (error) {
        showAlert('Could not connect to the API.', 'danger');
    }
}

async function loadEmergencyDonors() {
    try {
        const response = await fetch(`${apiUrl}?endpoint=emergency-donors`);
        const result = await response.json();
        if (result.success) {
            renderTable(result.data, 'Showing emergency donors');
        } else {
            showAlert(result.message || 'Failed to fetch emergency donors.', 'danger');
        }
    } catch (error) {
        showAlert('Could not connect to the API.', 'danger');
    }
}

function resetFilters() {
    document.getElementById('filterBloodType').value = '';
    document.getElementById('filterCity').value = '';
    loadDonors();
}

document.getElementById('donorForm').addEventListener('submit', async function (e) {
    e.preventDefault();

    const payload = {
        name: document.getElementById('name').value.trim(),
        blood_type: document.getElementById('blood_type').value.trim(),
        city: document.getElementById('city').value.trim(),
        phone: document.getElementById('phone').value.trim(),
        last_donation_date: document.getElementById('last_donation_date').value
    };

    try {
        const response = await fetch(`${apiUrl}?endpoint=donors`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(payload)
        });

        const result = await response.json();

        if (result.success) {
            showAlert(result.message || 'Donor registered successfully.', 'success');
            document.getElementById('donorForm').reset();
            loadDonors();
        } else {
            showAlert(result.message || 'Failed to register donor.', 'danger');
        }
    } catch (error) {
        showAlert('Could not connect to the API.', 'danger');
    }
});

async function deleteDonor(id) {
    if (!confirm('Are you sure you want to delete this donor?')) {
        return;
    }

    try {
        const response = await fetch(`${apiUrl}?endpoint=donors&id=${id}`, {
            method: 'DELETE'
        });

        const result = await response.json();

        if (result.success) {
            showAlert(result.message || 'Donor deleted successfully.', 'success');
            loadDonors();
        } else {
            showAlert(result.message || 'Failed to delete donor.', 'danger');
        }
    } catch (error) {
        showAlert('Could not connect to the API.', 'danger');
    }
}

loadDonors();
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>