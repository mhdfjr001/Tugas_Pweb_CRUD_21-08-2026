        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
// Auto dismiss alert
setTimeout(function() {
    $('.alert').fadeOut('slow');
}, 5000);

// Confirm delete
function confirmDelete(message) {
    return confirm(message || 'Yakin ingin menghapus data ini?');
}
</script>
</body>
</html>