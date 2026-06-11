// Interaction for MGLSI News: modal, search, filters
document.addEventListener('DOMContentLoaded', function(){
    // Open article modal
    document.querySelectorAll('.read-more').forEach(function(btn){
        btn.addEventListener('click', function(e){
            e.preventDefault();
            var card = btn.closest('.article-card');
            var title = card.querySelector('.article-title').textContent;
            var cat = card.querySelector('.article-category').textContent;
            var date = card.querySelector('.article-date').textContent;
            var content = card.querySelector('.full-content').textContent;

            document.getElementById('modalTitle').textContent = title;
            document.getElementById('modalCategory').textContent = cat;
            document.getElementById('modalDate').textContent = date;
            document.getElementById('modalContent').textContent = content;
            document.getElementById('articleModal').style.display = 'block';
        });
    });

    // Close modal
    document.querySelectorAll('.close').forEach(function(el){
        el.addEventListener('click', function(){
            document.getElementById('articleModal').style.display = 'none';
        });
    });
    window.addEventListener('click', function(e){
        var modal = document.getElementById('articleModal');
        if (e.target === modal) modal.style.display = 'none';
    });

    // Search
    var searchInput = document.getElementById('searchInput');
    if (searchInput) {
        searchInput.addEventListener('input', function(){
            var q = this.value.toLowerCase();
            document.querySelectorAll('.article-card').forEach(function(card){
                var title = card.querySelector('.article-title').textContent.toLowerCase();
                var content = card.querySelector('.full-content').textContent.toLowerCase();
                card.style.display = (title.indexOf(q) !== -1 || content.indexOf(q) !== -1) ? '' : 'none';
            });
        });
    }

    // Filters
    document.querySelectorAll('.filter-btn').forEach(function(btn){
        btn.addEventListener('click', function(){
            document.querySelectorAll('.filter-btn').forEach(function(b){ b.classList.remove('active'); });
            btn.classList.add('active');
            var cat = btn.getAttribute('data-category');
            document.querySelectorAll('.article-card').forEach(function(card){
                if (cat === 'all') { card.style.display = ''; return; }
                if (card.getAttribute('data-category') === cat || card.getAttribute('data-category') === btn.textContent) {
                    card.style.display = '';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    });
});
