// POS Table Selection Handler
(function() {
    'use strict';

    // Get CSRF token from page
    function getCsrfToken() {
        const token = document.querySelector('meta[name="csrf-token"]');
        return token ? token.getAttribute('content') : '';
    }

    // Initialize cart when table is selected
    function initializeTableCart(tableId, tableName) {
        if (!tableId) {
            return;
        }

        const csrfToken = getCsrfToken();
        const routeUrl = '/admin/pos/initialize-table-cart';

        // Show loading state
        const tableSelect = document.getElementById('pos-table-select');
        if (tableSelect) {
            tableSelect.disabled = true;
        }

        // Make AJAX call to create cart
        fetch(routeUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                table_id: tableId,
                customer_id: null
            })
        })
        .then(response => response.json())
        .then(data => {
            if (tableSelect) {
                tableSelect.disabled = false;
            }

            if (data.status === 'success') {
                // Show success message with order details
                showTableCartNotification({
                    cartId: data.cart_id,
                    orderId: data.order_id,
                    tableName: data.table_no,
                    createdAt: data.created_at
                });

                // Store cart info in session/localStorage if needed
                localStorage.setItem('pos-current-cart', JSON.stringify({
                    cartId: data.cart_id,
                    orderId: data.order_id,
                    tableName: data.table_no,
                    createdAt: data.created_at
                }));

            } else {
                showTableCartError(data.msg || 'Failed to initialize cart');
            }
        })
        .catch(error => {
            if (tableSelect) {
                tableSelect.disabled = false;
            }
            console.error('Error:', error);
            showTableCartError('Error: ' + error.message);
        });
    }

    // Show success notification
    function showTableCartNotification(cartInfo) {
        const alertHtml = `
            <div class="alert alert-success alert-dismissible fade show" role="alert" style="margin-bottom: 15px;">
                <strong>Table Selected Successfully!</strong><br>
                <small>
                    Order ID: <strong>${cartInfo.orderId}</strong><br>
                    Table: <strong>${cartInfo.tableName}</strong><br>
                    Time: <strong>${new Date(cartInfo.createdAt).toLocaleTimeString()}</strong>
                </small>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        `;

        // Insert at the top of pos-right
        const posRight = document.querySelector('.pos-right');
        if (posRight) {
            posRight.insertAdjacentHTML('afterbegin', alertHtml);

            // Auto-dismiss after 5 seconds
            setTimeout(() => {
                const alert = posRight.querySelector('.alert');
                if (alert) {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                }
            }, 5000);
        }
    }

    // Show error notification
    function showTableCartError(message) {
        const alertHtml = `
            <div class="alert alert-danger alert-dismissible fade show" role="alert" style="margin-bottom: 15px;">
                <strong>Error!</strong> ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        `;

        const posRight = document.querySelector('.pos-right');
        if (posRight) {
            posRight.insertAdjacentHTML('afterbegin', alertHtml);

            setTimeout(() => {
                const alert = posRight.querySelector('.alert');
                if (alert) {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                }
            }, 5000);
        }
    }

    // Setup event listeners
    function setupTableSelectListener() {
        const tableSelect = document.getElementById('pos-table-select');

        if (tableSelect) {
            tableSelect.addEventListener('change', function(e) {
                const selectedTableId = this.value;
                const selectedOption = this.options[this.selectedIndex];
                const tableName = selectedOption.getAttribute('data-table-name');

                if (selectedTableId) {
                    initializeTableCart(parseInt(selectedTableId), tableName);
                }
            });
        }
    }

    // Initialize when DOM is ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', setupTableSelectListener);
    } else {
        setupTableSelectListener();
    }
})();
