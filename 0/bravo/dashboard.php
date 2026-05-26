<?php
require_once 'actions.php'; // This checks auth and loads get_mailboxes() function

$mailboxes = get_mailboxes();

$success_msg = $_SESSION['success_msg'] ?? '';
$error_msg = $_SESSION['error_msg'] ?? '';
unset($_SESSION['success_msg'], $_SESSION['error_msg']);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - College of Education Gindiri</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar">
        <a href="dashboard.php" class="navbar-brand">
            <!-- Logo will be added here later -->
            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="var(--primary-blue)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                <polyline points="22,6 12,13 2,6"></polyline>
            </svg>
            COEG Mail Admin
        </a>
        <div>
            <span style="margin-right: 1rem; font-weight: 500;">Admin</span>
            <a href="logout.php" class="btn btn-danger">Logout</a>
        </div>
    </nav>

    <div class="dashboard-container">
        
        <?php if ($success_msg): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($success_msg); ?></div>
        <?php endif; ?>
        
        <?php if ($error_msg): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($error_msg); ?></div>
        <?php endif; ?>

        <div class="grid-2">
            <!-- Add Single User Form -->
            <div class="card">
                <h2>
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="8.5" cy="7" r="4"></circle><line x1="20" y1="8" x2="20" y2="14"></line><line x1="23" y1="11" x2="17" y2="11"></line></svg>
                    Add Single User
                </h2>
                <form method="POST" action="actions.php">
                    <input type="hidden" name="action" value="add_single">
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="firstname">First Name</label>
                            <input type="text" id="firstname" name="firstname" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="lastname">Last Name</label>
                            <input type="text" id="lastname" name="lastname" class="form-control" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="username">Username</label>
                            <input type="text" id="username" name="username" class="form-control" required placeholder="e.g. student1">
                        </div>
                        <div class="form-group">
                            <label for="quota">Quota (MB)</label>
                            <input type="number" id="quota" name="quota" class="form-control" value="<?php echo DEFAULT_QUOTA; ?>" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="single_password">Password</label>
                        <input type="password" id="single_password" name="password" class="form-control" required>
                    </div>

                    <button type="submit" class="btn btn-primary mt-3">Create User</button>
                </form>
            </div>

            <!-- Bulk Add Form -->
            <div class="card">
                <h2>
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                    Bulk Add Users
                </h2>
                <p style="color: var(--text-muted); margin-bottom: 1.5rem; font-size: 0.875rem;">Upload a CSV file to add multiple users at once. <a href="template.csv" style="color: var(--primary-blue); font-weight: 500;">Download Template</a></p>
                
                <form method="POST" action="actions.php" enctype="multipart/form-data" onsubmit="return processCSV(event)">
                    <input type="hidden" name="action" value="bulk_add">
                    
                    <div class="file-upload-wrapper">
                        <input type="file" id="csv_file" name="csv_file" class="file-upload-input" accept=".csv" required onchange="updateFileName(this)">
                        <div class="file-upload-text" id="file_text">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="17 8 12 3 7 8"></polyline><line x1="12" y1="3" x2="12" y2="15"></line></svg>
                            <br>
                            Click to browse or drag CSV here
                        </div>
                    </div>
                    
                    <button type="submit" id="bulk-submit-btn" class="btn btn-accent mt-3" style="width: 100%;">Upload & Process CSV</button>
                </form>

                <div id="bulk-progress-container" style="display:none; margin-top: 1.5rem; padding: 1rem; border-radius: 0.5rem; background-color: #f8fafc; border: 1px solid var(--border-color);">
                    <h3 style="font-size: 1rem; color: var(--primary-blue); margin-bottom: 1rem;">Upload Progress</h3>
                    <div style="display: flex; gap: 1rem; margin-bottom: 1rem;">
                        <div style="flex: 1; padding: 1rem; background: var(--white); border-radius: 0.5rem; text-align: center; box-shadow: var(--shadow-sm);">
                            <div style="font-size: 2rem; font-weight: 700; color: var(--text-main);" id="stat-total">0</div>
                            <div style="font-size: 0.75rem; color: var(--text-muted);">Total</div>
                        </div>
                        <div style="flex: 1; padding: 1rem; background: var(--white); border-radius: 0.5rem; text-align: center; box-shadow: var(--shadow-sm);">
                            <div style="font-size: 2rem; font-weight: 700; color: var(--success);" id="stat-success">0</div>
                            <div style="font-size: 0.75rem; color: var(--text-muted);">Success</div>
                        </div>
                        <div style="flex: 1; padding: 1rem; background: var(--white); border-radius: 0.5rem; text-align: center; box-shadow: var(--shadow-sm);">
                            <div style="font-size: 2rem; font-weight: 700; color: var(--error);" id="stat-error">0</div>
                            <div style="font-size: 0.75rem; color: var(--text-muted);">Failed</div>
                        </div>
                    </div>
                    <div style="width: 100%; background-color: var(--border-color); border-radius: 999px; height: 8px; margin-bottom: 1rem;">
                        <div id="progress-bar" style="background-color: var(--primary-blue); height: 8px; border-radius: 999px; width: 0%; transition: width 0.3s;"></div>
                    </div>
                    <div id="error-log" style="display: none; margin-top: 1rem; padding: 1rem; background-color: #fef2f2; border: 1px solid #fca5a5; border-radius: 0.5rem; font-size: 0.875rem; max-height: 200px; overflow-y: auto;">
                        <strong style="color: var(--error); margin-bottom: 0.5rem; display: block;">Error Details:</strong>
                        <ul id="error-list" style="margin-left: 1.5rem; color: #dc2626; list-style-type: disc;"></ul>
                    </div>
                    <button id="reload-btn" class="btn btn-primary mt-3" style="display: none; width: 100%;" onclick="window.location.reload()">Done! Refresh Page</button>
                </div>
                
                <div id="csv-preview-container" style="display:none; margin-top: 1.5rem; border: 1px solid var(--border-color); border-radius: 0.5rem; padding: 1rem;">
                    <h3 style="font-size: 1rem; color: var(--primary-blue); margin-bottom: 0.5rem;">Data Preview</h3>
                    <div class="table-responsive" style="max-height: 250px; overflow-y: auto;">
                        <table id="csv-preview-table" style="font-size: 0.875rem; margin-top: 0;">
                            <!-- Data injected via JS -->
                        </table>
                    </div>
                </div>

                <script>
                    window.csvDataRows = [];

                    function updateFileName(input) {
                        if (input.files && input.files[0]) {
                            const file = input.files[0];
                            document.getElementById('file_text').innerHTML = `<strong style="color: var(--text-main);">Selected File:</strong><br><span style="color: var(--primary-blue);">${file.name}</span>`;
                            
                            const reader = new FileReader();
                            reader.onload = function(e) {
                                const text = e.target.result;
                                const rows = text.split(/\r?\n/);
                                window.csvDataRows = [];
                                let tableHTML = '<thead><tr>';
                                let tbodyHTML = '<tbody>';
                                let hasData = false;
                                
                                for(let i = 0; i < rows.length; i++) {
                                    const row = rows[i].trim();
                                    if (!row) continue;
                                    
                                    const cols = row.split(',');
                                    
                                    if (i === 0) {
                                        cols.forEach(col => {
                                            tableHTML += `<th style="padding: 0.5rem; background: #f1f5f9;">${col}</th>`;
                                        });
                                        tableHTML += '</tr></thead>';
                                    } else {
                                        hasData = true;
                                        window.csvDataRows.push(cols);
                                        tbodyHTML += '<tr>';
                                        cols.forEach(col => {
                                            tbodyHTML += `<td style="padding: 0.5rem;">${col}</td>`;
                                        });
                                        tbodyHTML += '</tr>';
                                    }
                                }
                                tbodyHTML += '</tbody>';
                                
                                if (hasData) {
                                    document.getElementById('csv-preview-table').innerHTML = tableHTML + tbodyHTML;
                                    document.getElementById('csv-preview-container').style.display = 'block';
                                    document.getElementById('bulk-submit-btn').innerHTML = 'Confirm & Process Data';
                                }
                            };
                            reader.readAsText(file);
                        } else {
                            window.csvDataRows = [];
                            document.getElementById('csv-preview-container').style.display = 'none';
                            document.getElementById('bulk-submit-btn').innerHTML = 'Upload & Process CSV';
                            document.getElementById('file_text').innerHTML = `
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width: 24px; height: 24px; margin-bottom: 0.5rem;"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="17 8 12 3 7 8"></polyline><line x1="12" y1="3" x2="12" y2="15"></line></svg>
                                <br>
                                Click to browse or drag CSV here
                            `;
                        }
                    }

                    async function processCSV(event) {
                        event.preventDefault();
                        if (window.csvDataRows.length === 0) return false;
                        
                        const btn = document.getElementById('bulk-submit-btn');
                        const total = window.csvDataRows.length;
                        let successCount = 0;
                        let errorCount = 0;
                        
                        btn.style.display = 'none';
                        document.getElementById('csv-preview-container').style.display = 'none';
                        document.getElementById('bulk-progress-container').style.display = 'block';
                        document.getElementById('stat-total').innerText = total;
                        
                        const errorList = document.getElementById('error-list');
                        const errorLog = document.getElementById('error-log');
                        const progressBar = document.getElementById('progress-bar');
                        
                        for (let i = 0; i < total; i++) {
                            const cols = window.csvDataRows[i];
                            const username = cols[2] || 'Unknown';
                            
                            try {
                                const formData = new URLSearchParams();
                                formData.append('action', 'add_single_ajax');
                                formData.append('firstname', cols[0] || '');
                                formData.append('lastname', cols[1] || '');
                                formData.append('username', username);
                                formData.append('password', cols[3] || '');

                                const response = await fetch('actions.php', {
                                    method: 'POST',
                                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                                    body: formData
                                });
                                
                                const result = await response.json();
                                if (result.ok) {
                                    successCount++;
                                    document.getElementById('stat-success').innerText = successCount;
                                } else {
                                    errorCount++;
                                    document.getElementById('stat-error').innerText = errorCount;
                                    errorLog.style.display = 'block';
                                    const li = document.createElement('li');
                                    let errText = `Row ${i + 2} (${username}): ${result.msg || 'Unknown API error'}`;
                                    if (result.debug_url) errText += ` | URL: ${result.debug_url}`;
                                    if (result.debug_curl_error) errText += ` | cURL: ${result.debug_curl_error}`;
                                    if (result.debug_raw) errText += ` | Raw: ${result.debug_raw.substring(0, 200)}`;
                                    li.innerText = errText;
                                    errorList.appendChild(li);
                                }
                            } catch (e) {
                                errorCount++;
                                document.getElementById('stat-error').innerText = errorCount;
                                errorLog.style.display = 'block';
                                const li = document.createElement('li');
                                li.innerText = `Row ${i + 2} (${username}): Network or server error`;
                                errorList.appendChild(li);
                            }
                            
                            progressBar.style.width = (((i + 1) / total) * 100) + '%';
                        }
                        
                        document.getElementById('reload-btn').style.display = 'block';
                        return false;
                    }
                </script>
            </div>
        </div>

        <!-- Mailboxes List -->
        <div class="card">
            <h2>
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="4" width="20" height="16" rx="2"></rect><path d="M10 4v4"></path><path d="M2 8h20"></path><path d="M6 4v4"></path></svg>
                Current Mailboxes
            </h2>
            
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Email Address</th>
                            <th>Name</th>
                            <th>Quota</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($mailboxes) || !is_array($mailboxes)): ?>
                        <tr>
                            <td colspan="5" style="text-align: center; color: var(--text-muted);">No mailboxes found or API not configured.</td>
                        </tr>
                        <?php else: ?>
                            <?php foreach ($mailboxes as $mailbox): ?>
                            <tr>
                                <td><span style="font-weight: 500; color: var(--text-main);"><?php echo htmlspecialchars($mailbox['username'] ?? $mailbox['address'] ?? ''); ?></span></td>
                                <td><?php echo htmlspecialchars($mailbox['name'] ?? ''); ?></td>
                                <td>
                                    <?php 
                                        $quota = isset($mailbox['quota']) ? $mailbox['quota'] : 0;
                                        // Some mailcow instances might return quota in bytes, usually it's in bytes from the API response
                                        $quota_mb = round($quota / (1024 * 1024));
                                        if($quota_mb == 0) echo "Unlimited";
                                        else echo htmlspecialchars($quota_mb . ' MB');
                                    ?>
                                </td>
                                <td>
                                    <?php if(isset($mailbox['active']) && $mailbox['active'] == 1): ?>
                                        <span class="badge">Active</span>
                                    <?php else: ?>
                                        <span class="badge" style="background-color: #fef2f2; color: #ef4444;">Inactive</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <form method="POST" action="actions.php" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this user?');">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="email" value="<?php echo htmlspecialchars($mailbox['username'] ?? $mailbox['address'] ?? ''); ?>">
                                        <button type="submit" class="btn btn-danger">Delete</button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</body>
</html>
