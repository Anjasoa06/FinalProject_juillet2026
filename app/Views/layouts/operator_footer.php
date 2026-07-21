                <div class="text-center text-muted mt-4 pt-3 border-top">
                    <small>Mobile Money - Opérateur &copy; 2026</small>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.alert:not(.alert-permanent)').forEach(function(alert) {
                setTimeout(function() {
                    var closeBtn = alert.querySelector('.btn-close');
                    if (closeBtn) closeBtn.click();
                }, 5000);
            });
        });
    </script>
</body>
</html>