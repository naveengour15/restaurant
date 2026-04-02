<button id="openSearchBtn" class="search-float-btn">
    🔍
</button>

<script>
document.getElementById('openSearchBtn').addEventListener('click', function () {

    let tenant_id = "{{ request('tenant_id') }}";
    let table_id = "{{ request('table_id') }}";

    // 🔥 redirect to search page
    window.location.href = `?tenant_id=${tenant_id}&table_id=${table_id}&qrmenu=true&search_page=true`;
});
</script>