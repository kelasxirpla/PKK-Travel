    </div><!-- /.dashboard-content -->
</div><!-- /.dashboard-main -->
<script>
const sidebar = document.getElementById('sidebar');
document.getElementById('sidebarToggle').addEventListener('click', () => sidebar.classList.toggle('open'));
document.getElementById('sidebarClose').addEventListener('click',  () => sidebar.classList.remove('open'));
</script>
<?= $extra_js ?? '' ?>
</body>
</html>
