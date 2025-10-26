<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>AI Driver Management Test</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <div class="container-fluid mt-4">
        <h1 class="mb-4">
            <i class="fas fa-robot text-primary me-2"></i>
            AI Driver Management Test
        </h1>
        
        <!-- AI Status Overview -->
        <div class="row mb-4">
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-primary shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                    Total Drivers
                                </div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800" id="totalDrivers">
                                    4
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-users fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-success shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                    AI Active
                                </div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800" id="activeAIDrivers">
                                    0
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-robot fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-warning shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                    AI Activating
                                </div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800" id="activatingAIDrivers">
                                    0
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-spinner fa-spin fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-danger shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                    AI Errors
                                </div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800" id="errorAIDrivers">
                                    0
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-exclamation-triangle fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Driver Table -->
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-list me-2"></i>
                    Driver AI Status
                </h6>
                <div class="d-flex align-items-center">
                    <select class="form-select me-2" style="width: auto;">
                        <option>All Status</option>
                    </select>
                    <button class="btn btn-primary btn-sm">
                        <i class="fas fa-download me-1"></i>
                        Export
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" id="aiDriverTable">
                        <thead>
                            <tr>
                                <th>Driver</th>
                                <th>WhatsApp</th>
                                <th>AI Status</th>
                                <th>Work Schedule</th>
                                <th>Last Activity</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr data-driver-id="1">
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-sm bg-success rounded-circle d-flex align-items-center justify-content-center me-3">
                                            <i class="fas fa-user text-white"></i>
                                        </div>
                                        <div>
                                            <div class="font-weight-bold">Rivaldi</div>
                                            <div class="text-muted small">driver@travel.com</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-success">
                                        <i class="fab fa-whatsapp me-1"></i>
                                        087778327975
                                    </button>
                                </td>
                                <td>
                                    <span class="badge bg-secondary" id="aiStatus1">Inactive</span>
                                </td>
                                <td>
                                    <span class="badge bg-secondary me-2">
                                        <i class="fas fa-clock me-1"></i>
                                        Off Work
                                    </span>
                                    <button class="btn btn-sm btn-outline-secondary">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                </td>
                                <td>Never</td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <button class="btn btn-sm btn-success" onclick="activateAI(1)">
                                            <i class="fas fa-play me-1"></i>
                                            Activate AI
                                        </button>
                                        <button class="btn btn-sm btn-outline-info" onclick="viewChatLogs(1)">
                                            <i class="fas fa-comments"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-secondary" onclick="testAIResponse(1)">
                                            <i class="fas fa-flask"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <tr data-driver-id="2">
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-sm bg-success rounded-circle d-flex align-items-center justify-content-center me-3">
                                            <i class="fas fa-user text-white"></i>
                                        </div>
                                        <div>
                                            <div class="font-weight-bold">Firman Maulana</div>
                                            <div class="text-muted small">firsk@gmail.com</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-success">
                                        <i class="fab fa-whatsapp me-1"></i>
                                        081236893055
                                    </button>
                                </td>
                                <td>
                                    <span class="badge bg-secondary" id="aiStatus2">Inactive</span>
                                </td>
                                <td>
                                    <span class="badge bg-secondary me-2">
                                        <i class="fas fa-clock me-1"></i>
                                        Off Work
                                    </span>
                                    <button class="btn btn-sm btn-outline-secondary">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                </td>
                                <td>Never</td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <button class="btn btn-sm btn-success" onclick="activateAI(2)">
                                            <i class="fas fa-play me-1"></i>
                                            Activate AI
                                        </button>
                                        <button class="btn btn-sm btn-outline-info" onclick="viewChatLogs(2)">
                                            <i class="fas fa-comments"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-secondary" onclick="testAIResponse(2)">
                                            <i class="fas fa-flask"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <!-- Test Results -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-test-tube me-2"></i>
                    Test Results
                </h6>
            </div>
            <div class="card-body">
                <div id="testResults">
                    <p class="text-muted">Click "Activate AI" buttons to test functionality...</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
    // Global variables
    let testResults = [];
    
    // Initialize page
    document.addEventListener('DOMContentLoaded', function() {
        console.log('AI Driver Management Test Page loaded');
        addTestResult('Page loaded successfully');
        
        // Check if CSRF token exists
        const csrfToken = document.querySelector('meta[name="csrf-token"]');
        if (csrfToken) {
            console.log('CSRF token found:', csrfToken.getAttribute('content'));
            addTestResult('CSRF token found: ' + csrfToken.getAttribute('content').substring(0, 10) + '...');
        } else {
            console.error('CSRF token not found!');
            addTestResult('❌ CSRF token not found!', 'error');
        }
        
        // Check if buttons exist
        const activateButtons = document.querySelectorAll('button[onclick*="activateAI"]');
        console.log('Found activate buttons:', activateButtons.length);
        addTestResult('Found ' + activateButtons.length + ' activate buttons');
        
        // Load initial AI status
        loadAIStatus();
    });
    
    // Load AI status for all drivers
    function loadAIStatus() {
        console.log('loadAIStatus called');
        addTestResult('Loading AI status...');
        
        fetch('/test-ai-page', {
            method: 'GET',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'X-Requested-With': 'XMLHttpRequest'
            },
            credentials: 'same-origin'
        })
        .then(response => {
            console.log('Status response received:', response.status, response.statusText);
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            console.log('Status data received:', data);
            if (data.status === 'success') {
                addTestResult('✅ AI status loaded successfully');
                updateAIStatusOverview(data.drivers);
            } else {
                console.error('API Error:', data.message);
                addTestResult('❌ API Error: ' + data.message, 'error');
            }
        })
        .catch(error => {
            console.error('Error loading AI status:', error);
            addTestResult('❌ Error loading AI status: ' + error.message, 'error');
        });
    }
    
    // Update AI status overview cards
    function updateAIStatusOverview(drivers) {
        const activeCount = drivers.filter(d => d.ai_status === 'active').length;
        const activatingCount = drivers.filter(d => d.ai_status === 'activating').length;
        const errorCount = drivers.filter(d => d.ai_status === 'error').length;
        
        document.getElementById('activeAIDrivers').textContent = activeCount;
        document.getElementById('activatingAIDrivers').textContent = activatingCount;
        document.getElementById('errorAIDrivers').textContent = errorCount;
        
        addTestResult('Updated overview cards: Active=' + activeCount + ', Activating=' + activatingCount + ', Errors=' + errorCount);
    }
    
    // Activate AI for driver
    function activateAI(driverId) {
        console.log('activateAI called with driverId:', driverId);
        addTestResult('🔄 Activating AI for driver ID: ' + driverId);
        
        if (!confirm('Are you sure you want to activate AI for this driver?')) {
            console.log('User cancelled activation');
            addTestResult('❌ User cancelled activation');
            return;
        }
        
        console.log('User confirmed activation');
        addTestResult('✅ User confirmed activation');
        
        // Show loading state
        const button = document.querySelector(`button[onclick="activateAI(${driverId})"]`);
        if (button) {
            console.log('Button found, setting loading state');
            button.disabled = true;
            button.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Activating...';
            addTestResult('✅ Button found, loading state set');
        } else {
            console.error('Button not found for driverId:', driverId);
            addTestResult('❌ Button not found for driverId: ' + driverId, 'error');
        }
        
        // Get CSRF token
        const csrfToken = document.querySelector('meta[name="csrf-token"]');
        if (!csrfToken) {
            console.error('CSRF token not found');
            addTestResult('❌ CSRF token not found', 'error');
            return;
        }
        
        console.log('CSRF token found:', csrfToken.getAttribute('content'));
        addTestResult('✅ CSRF token found');
        
        fetch('/test-ai-activate', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken.getAttribute('content'),
                'X-Requested-With': 'XMLHttpRequest'
            },
            credentials: 'same-origin',
            body: JSON.stringify({ driver_id: driverId })
        })
        .then(response => {
            console.log('Response received:', response.status, response.statusText);
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            console.log('Response data:', data);
            if (data.status === 'success') {
                addTestResult('✅ AI activation successful: ' + data.message, 'success');
                showNotification(data.message, 'success');
                loadAIStatus();
            } else {
                addTestResult('❌ Activation failed: ' + data.message, 'error');
                showNotification(data.message, 'error');
                // Reset button state
                if (button) {
                    button.disabled = false;
                    button.innerHTML = '<i class="fas fa-play me-1"></i>Activate AI';
                }
            }
        })
        .catch(error => {
            console.error('Error activating AI:', error);
            addTestResult('❌ Error activating AI: ' + error.message, 'error');
            showNotification('Error activating AI: ' + error.message, 'error');
            // Reset button state
            if (button) {
                button.disabled = false;
                button.innerHTML = '<i class="fas fa-play me-1"></i>Activate AI';
            }
        });
    }
    
    // View chat logs
    function viewChatLogs(driverId) {
        console.log('viewChatLogs called with driverId:', driverId);
        addTestResult('📱 View chat logs for driver ID: ' + driverId);
        showNotification('Chat logs feature not implemented yet', 'info');
    }
    
    // Test AI response
    function testAIResponse(driverId) {
        console.log('testAIResponse called with driverId:', driverId);
        addTestResult('🧪 Test AI response for driver ID: ' + driverId);
        showNotification('Test AI response feature not implemented yet', 'info');
    }
    
    // Show notification
    function showNotification(message, type = 'info') {
        console.log('showNotification called:', message, type);
        
        // Simple notification implementation
        const alertClass = type === 'success' ? 'alert-success' : 
                         type === 'error' ? 'alert-danger' : 
                         type === 'warning' ? 'alert-warning' : 'alert-info';
        
        const notification = document.createElement('div');
        notification.className = `alert ${alertClass} alert-dismissible fade show position-fixed`;
        notification.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
        notification.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        
        document.body.appendChild(notification);
        
        // Auto remove after 5 seconds
        setTimeout(() => {
            if (notification.parentNode) {
                notification.parentNode.removeChild(notification);
            }
        }, 5000);
    }
    
    // Add test result
    function addTestResult(message, type = 'info') {
        const timestamp = new Date().toLocaleTimeString();
        const resultDiv = document.createElement('div');
        resultDiv.className = `alert alert-${type === 'error' ? 'danger' : type === 'success' ? 'success' : 'info'} alert-sm`;
        resultDiv.innerHTML = `<small>[${timestamp}] ${message}</small>`;
        
        document.getElementById('testResults').appendChild(resultDiv);
        
        // Scroll to bottom
        document.getElementById('testResults').scrollTop = document.getElementById('testResults').scrollHeight;
    }
    </script>
</body>
</html>
