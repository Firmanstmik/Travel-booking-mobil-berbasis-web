<li class="nav-item dropdown">
  <a class="nav-link count-indicator dropdown-toggle" id="notificationDropdown" href="#" data-bs-toggle="dropdown">
    <i class="mdi mdi-bell-outline"></i>
    <span class="count-symbol"></span> 
  </a>
  <div class="dropdown-menu dropdown-menu-end navbar-dropdown preview-list" aria-labelledby="notificationDropdown">
    <h6 class="p-3 mb-0">Notifications</h6>
    <div class="dropdown-divider"></div>

    <div id="notificationContainer">
      <p class="text-center p-3 mb-0">No new notifications</p>
    </div>
    <div class="dropdown-divider" id="clearNotificationsDivider" style="display: none;"></div>
    <h6 id="clearNotifications" class="p-3 mb-0 text-center" style="cursor: pointer; display: none;" onclick="clearAllNotifications()">Clear All Notification</h6>
  </div>
</li>

<script>
  function clearAllNotifications() {
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    fetch('/dashboard/notifications/clear', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': csrfToken 
      }
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        const countSymbol = document.querySelector('.count-symbol');
        countSymbol.style.display = 'none'; 
        countSymbol.classList.remove('bg-danger');

        const notificationContainer = document.getElementById('notificationContainer');
        notificationContainer.innerHTML = `<p class="text-center p-3 mb-0">No new notifications</p>`;

        document.getElementById('clearNotifications').style.display = 'none';
        document.getElementById('clearNotificationsDivider').style.display = 'none';
      }
    })
    .catch(error => console.error('Error:', error));
  }

  document.addEventListener('DOMContentLoaded', function() {
    const notificationDropdown = document.getElementById('notificationDropdown');
    const notificationContainer = document.getElementById('notificationContainer');
    const countSymbol = document.querySelector('.count-symbol');
    const clearNotifications = document.getElementById('clearNotifications');
    const clearNotificationsDivider = document.getElementById('clearNotificationsDivider');

    function loadNotifications() {
      fetch('/dashboard/notifications')
        .then(response => response.json())
        .then(data => {
          notificationContainer.innerHTML = '';

          if (data.length > 0) {
            data.forEach(notification => {
              const bookingUrl = `/dashboard/bookings/${notification.id}`;

              notificationContainer.innerHTML += `
                <a class="dropdown-item preview-item notification-item" href="${bookingUrl}">
                  <div class="preview-thumbnail">
                    <div class="preview-icon bg-success">
                      <i class="mdi mdi-calendar"></i>
                    </div>
                  </div>
                  <div class="preview-item-content d-flex align-items-start flex-column justify-content-center">
                    <h6 class="preview-subject font-weight-normal mb-1">New Booking</h6>
                    <p class="text-gray ellipsis mb-0">${notification.car_name}</p>
                  </div>
                </a>
              `;
            });
            countSymbol.style.display = 'inline-block'; 
            countSymbol.classList.add('bg-danger'); 

            clearNotifications.style.display = 'block';
            clearNotificationsDivider.style.display = 'block';
          } else {
            notificationContainer.innerHTML = `<p class="text-center p-3 mb-0">No new notifications</p>`;
            countSymbol.style.display = 'none'; 
            countSymbol.classList.remove('bg-danger'); 

            clearNotifications.style.display = 'none';
            clearNotificationsDivider.style.display = 'none';
          }

          document.querySelectorAll('.notification-item').forEach(item => {
            item.addEventListener('click', () => {
              countSymbol.style.display = 'none'; 
            });
          });
        });
    }
    loadNotifications();
  });
</script>
