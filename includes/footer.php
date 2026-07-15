
</div> <!-- End of main-content -->

<!-- Footer -->
<footer class="footer">
    <p>&copy; <?php echo date('Y'); ?> University Dormitory Management System. All rights reserved.</p>
</footer>

<?php
// JS link - same base path logic as header
$base_js = '';
$current_dir_js = basename(dirname($_SERVER['PHP_SELF']));
if ($current_dir_js == 'admin' || $current_dir_js == 'student') {
    $base_js = '../';
}
?>
<script src="<?php echo $base_js; ?>js/script.js"></script>
</body>
</html>
