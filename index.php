<?php
$baseUrl = ((isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? 'https' : 'http')
    . '://' . $_SERVER['HTTP_HOST']
    . rtrim(dirname($_SERVER['PHP_SELF']), '/\\');

$apiUrl = $baseUrl . '/api.php';
$appUrl = $baseUrl . '/app.php';
$postmanUrl = $baseUrl . '/blood_donation_api_postman_collection.json';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blood Donation API Documentation</title>
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Crect width='100' height='100' rx='20' fill='%23b91c1c'/%3E%3Cpath d='M50 18 C50 18, 28 44, 28 58 a22 22 0 0 0 44 0 C72 44, 50 18, 50 18z' fill='white'/%3E%3C/svg%3E">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        pre {
            background: #111827;
            color: #f9fafb;
            padding: 16px;
            border-radius: 12px;
            overflow-x: auto;
        }
        .endpoint-badge {
            font-size: 0.8rem;
            padding: 0.45rem 0.7rem;
            border-radius: 999px;
            font-weight: 700;
        }
        .method-get { background: #d1fae5; color: #065f46; }
        .method-post { background: #dbeafe; color: #1d4ed8; }
        .method-delete { background: #fee2e2; color: #b91c1c; }
        .hero {
            background: linear-gradient(135deg, #7f1d1d, #b91c1c);
        }
    </style>
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">
            Blood Donation API Docs
        </a>
        <div class="d-flex gap-2">
            <a href="<?= htmlspecialchars($appUrl) ?>" class="btn btn-light btn-sm">
                Open Web App
            </a>
            <a href="<?= htmlspecialchars($postmanUrl) ?>" download class="btn btn-outline-light btn-sm">
                Download Postman
            </a>
            <a href="<?= htmlspecialchars($apiUrl) ?>?endpoint=donors" target="_blank" class="btn btn-danger btn-sm">
                Open API
            </a>
        </div>
    </div>
</nav>

<section class="hero text-white py-5">
    <div class="container py-4">
        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <span class="badge bg-light text-danger mb-3 px-3 py-2">PHP REST API • MySQL • JSON Responses</span>
                <h1 class="display-5 fw-bold mb-3">Public Emergency Blood Donation API</h1>
                <p class="lead mb-4">
                    This API helps hospitals, NGOs, mobile apps, and emergency responders register blood donors,
                    retrieve donor records, filter donors by blood type or city, identify emergency donors,
                    and remove donor records when necessary.
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="#endpoints" class="btn btn-light text-danger fw-semibold">View Endpoints</a>
                    <a href="#examples" class="btn btn-outline-light">See Examples</a>
                    <a href="<?= htmlspecialchars($appUrl) ?>" class="btn btn-warning fw-semibold">Open Web App UI</a>
                    <a href="<?= htmlspecialchars($postmanUrl) ?>" download class="btn btn-outline-light">Download Postman Collection</a>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card border-0 shadow-lg">
                    <div class="card-body text-dark p-4">
                        <h5 class="fw-bold mb-3">Project Links</h5>
                        <div class="p-3 rounded bg-light border small mb-3">
                            <div class="mb-2"><strong>API URL:</strong></div>
                            <code><?= htmlspecialchars($apiUrl) ?></code>
                        </div>
                        <div class="p-3 rounded bg-light border small mb-3">
                            <div class="mb-2"><strong>Web App UI:</strong></div>
                            <code><?= htmlspecialchars($appUrl) ?></code>
                        </div>
                        <div class="p-3 rounded bg-light border small">
                            <div class="mb-2"><strong>Postman Collection:</strong></div>
                            <code><?= htmlspecialchars($postmanUrl) ?></code>
                        </div>
                        <hr>
                        <p class="mb-2"><strong>Response Format:</strong> JSON</p>
                        <p class="mb-2"><strong>Backend:</strong> PHP</p>
                        <p class="mb-0"><strong>Database:</strong> MySQL</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="container py-5">

    <div class="row g-4 mb-5">
        <div class="col-md-6 col-lg-3">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-body">
                    <h5 class="fw-bold">Register Donors</h5>
                    <p class="text-muted mb-0">Create new blood donor records using a POST request.</p>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-body">
                    <h5 class="fw-bold">Filter Donors</h5>
                    <p class="text-muted mb-0">Search donors by blood type or city using query parameters.</p>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-body">
                    <h5 class="fw-bold">Emergency Listing</h5>
                    <p class="text-muted mb-0">Find donors eligible for emergency donation based on last donation date.</p>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-body">
                    <h5 class="fw-bold">Delete Donors</h5>
                    <p class="text-muted mb-0">Remove donor records using the donor ID and DELETE method.</p>
                </div>
            </div>
        </div>
    </div>

    <section class="mb-5">
        <h2 class="fw-bold mb-3">Overview</h2>
        <p>
            The Public Emergency Blood Donation API is designed to provide a simple and reliable way to manage donor information.
            It allows systems to store donor records, retrieve all donors, search for donors by blood type or location,
            identify emergency-ready donors, and delete donor records when required.
        </p>
        <p class="mb-0">
            All endpoints return JSON responses. The API is suitable for integration with web applications,
            hospital dashboards, mobile apps, and humanitarian support systems.
        </p>
    </section>

    <section class="mb-5">
        <h2 class="fw-bold mb-3">Authentication</h2>
        <p class="mb-0">
            This version of the API does not require authentication. All endpoints are publicly accessible for demonstration
            and academic purposes. In a production system, token-based authentication or admin authorization should be added,
            especially for donor deletion and donor registration management.
        </p>
    </section>

    <section class="mb-5">
        <h2 class="fw-bold mb-3">Data Model</h2>
        <div class="card border-0 shadow-sm">
            <div class="card-body table-responsive">
                <table class="table table-bordered align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Field</th>
                            <th>Type</th>
                            <th>Description</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><code>id</code></td>
                            <td>Integer</td>
                            <td>Unique donor identifier</td>
                        </tr>
                        <tr>
                            <td><code>name</code></td>
                            <td>String</td>
                            <td>Full name of the donor</td>
                        </tr>
                        <tr>
                            <td><code>blood_type</code></td>
                            <td>String</td>
                            <td>Blood group such as O+, A-, AB+, B+</td>
                        </tr>
                        <tr>
                            <td><code>city</code></td>
                            <td>String</td>
                            <td>City where the donor is located</td>
                        </tr>
                        <tr>
                            <td><code>phone</code></td>
                            <td>String</td>
                            <td>Contact phone number of the donor</td>
                        </tr>
                        <tr>
                            <td><code>last_donation_date</code></td>
                            <td>Date</td>
                            <td>Date of the donor’s most recent blood donation</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <section id="endpoints" class="mb-5">
        <h2 class="fw-bold mb-4">API Endpoints</h2>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <span class="endpoint-badge method-post">POST</span>
                    <code><?= htmlspecialchars($apiUrl) ?>?endpoint=donors</code>
                </div>
                <h5 class="fw-bold">Register a New Donor</h5>
                <p>Create a new donor record in the database.</p>
<pre>{
  "name": "Uwase Claudine",
  "blood_type": "O+",
  "city": "Kigali",
  "phone": "0788123456",
  "last_donation_date": "2025-10-01"
}</pre>
                <h6 class="fw-bold">Success Response</h6>
<pre>{
  "success": true,
  "message": "Donor registered successfully."
}</pre>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <span class="endpoint-badge method-get">GET</span>
                    <code><?= htmlspecialchars($apiUrl) ?>?endpoint=donors</code>
                </div>
                <h5 class="fw-bold">Get All Donors</h5>
                <p>Returns a list of all donor records.</p>
                <h6 class="fw-bold">Success Response</h6>
<pre>{
  "success": true,
  "message": "Donors fetched successfully.",
  "data": [
    {
      "id": 1,
      "name": "Uwase Claudine",
      "blood_type": "O+",
      "city": "Kigali",
      "phone": "0788000001",
      "last_donation_date": "2025-10-01"
    }
  ]
}</pre>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <span class="endpoint-badge method-get">GET</span>
                    <code><?= htmlspecialchars($apiUrl) ?>?endpoint=donors&amp;blood_type=O+</code>
                </div>
                <h5 class="fw-bold">Filter Donors by Blood Type</h5>
                <p>Returns only donors matching the given blood type.</p>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <span class="endpoint-badge method-get">GET</span>
                    <code><?= htmlspecialchars($apiUrl) ?>?endpoint=donors&amp;city=Kigali</code>
                </div>
                <h5 class="fw-bold">Filter Donors by City</h5>
                <p>Returns only donors located in the specified city.</p>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <span class="endpoint-badge method-get">GET</span>
                    <code><?= htmlspecialchars($apiUrl) ?>?endpoint=emergency-donors</code>
                </div>
                <h5 class="fw-bold">Get Emergency Donors</h5>
                <p>
                    Returns donors who are considered eligible for emergency donation.
                    In this implementation, a donor is treated as an emergency donor if the difference between
                    the current date and the <code>last_donation_date</code> is at least 90 days.
                </p>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <span class="endpoint-badge method-delete">DELETE</span>
                    <code><?= htmlspecialchars($apiUrl) ?>?endpoint=donors&amp;id=1</code>
                </div>
                <h5 class="fw-bold">Delete Donor</h5>
                <p>Deletes the donor record matching the provided donor ID.</p>
                <h6 class="fw-bold">Success Response</h6>
<pre>{
  "success": true,
  "message": "Donor deleted successfully."
}</pre>
            </div>
        </div>
    </section>

    <section id="examples" class="mb-5">
        <h2 class="fw-bold mb-4">Testing Examples</h2>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <h5 class="fw-bold">Postman Setup</h5>
                <ol class="mb-0">
                    <li>Open Postman</li>
                    <li>Create a new request</li>
                    <li>Select the request method: GET, POST, or DELETE</li>
                    <li>Paste the endpoint URL</li>
                    <li>For POST requests, open the <strong>Body</strong> tab</li>
                    <li>Choose <strong>raw</strong> and set the format to <strong>JSON</strong></li>
                    <li>Send the request and inspect the JSON response</li>
                </ol>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <h5 class="fw-bold">Example: Get All Donors</h5>
<pre>GET <?= htmlspecialchars($apiUrl) ?>?endpoint=donors</pre>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <h5 class="fw-bold">Example: Register Donor</h5>
<pre>POST <?= htmlspecialchars($apiUrl) ?>?endpoint=donors</pre>
<pre>{
  "name": "Mukamana Aline",
  "blood_type": "B+",
  "city": "Musanze",
  "phone": "0788123000",
  "last_donation_date": "2025-07-10"
}</pre>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <h5 class="fw-bold">Example: Delete Donor</h5>
<pre>DELETE <?= htmlspecialchars($apiUrl) ?>?endpoint=donors&id=3</pre>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h5 class="fw-bold">Available Downloads and Tools</h5>
                <div class="d-flex flex-wrap gap-2">
                    <a href="<?= htmlspecialchars($appUrl) ?>" class="btn btn-danger">Open Web App UI</a>
                    <a href="<?= htmlspecialchars($postmanUrl) ?>" download class="btn btn-outline-dark">Download Postman Collection</a>
                    <a href="<?= htmlspecialchars($apiUrl) ?>?endpoint=donors" target="_blank" class="btn btn-outline-danger">Test Live API</a>
                </div>
            </div>
        </div>
    </section>

    <section class="mb-5">
        <h2 class="fw-bold mb-3">HTTP Status Codes Used</h2>
        <div class="card border-0 shadow-sm">
            <div class="card-body table-responsive">
                <table class="table table-bordered mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Status Code</th>
                            <th>Meaning</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>200</td>
                            <td>Request completed successfully</td>
                        </tr>
                        <tr>
                            <td>201</td>
                            <td>Resource created successfully</td>
                        </tr>
                        <tr>
                            <td>404</td>
                            <td>Endpoint or donor not found</td>
                        </tr>
                        <tr>
                            <td>422</td>
                            <td>Validation error or missing required data</td>
                        </tr>
                        <tr>
                            <td>500</td>
                            <td>Internal server or database connection error</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <section class="mb-5">
        <h2 class="fw-bold mb-3">Notes and Limitations</h2>
        <ul class="mb-0">
            <li>This API is designed for academic demonstration and learning purposes.</li>
            <li>No authentication is currently implemented.</li>
            <li>Delete operations are public in this version and should be secured in production.</li>
            <li>Input validation is basic and can be improved further.</li>
            <li>Emergency donor status is based on a simple 90-day eligibility rule.</li>
        </ul>
    </section>

</div>

<footer class="bg-dark text-white mt-5">
    <div class="container py-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <h5 class="fw-bold mb-1">Public Emergency Blood Donation API</h5>
                <p class="mb-0 text-light">Simple REST API documentation page for capstone presentation and testing.</p>
            </div>
            <div class="d-flex gap-2">
                <a href="<?= htmlspecialchars($appUrl) ?>" class="btn btn-light">Web App UI</a>
                <a href="<?= htmlspecialchars($postmanUrl) ?>" download class="btn btn-outline-light">Download Postman</a>
                <a href="<?= htmlspecialchars($apiUrl) ?>?endpoint=donors" target="_blank" class="btn btn-danger">Test Live Endpoint</a>
            </div>
        </div>
    </div>
</footer>

</body>
</html>