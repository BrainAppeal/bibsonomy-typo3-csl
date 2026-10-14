window.addEventListener("DOMContentLoaded", function () {
    // Event delegation for click-based actions
    document.addEventListener('click', function (e) {
        var target = e.target.closest('[data-action]');
        if (!target) return;

        var action = target.dataset.action;
        if (action === 'toggle-snippet') {
            e.preventDefault();
            toggleSnippet(target);
        } else if (action === 'reset-filter') {
            // Group anchors (href="#posts_...") reset the filter too, but must still jump to their group
            if (target.getAttribute('href') === '#') {
                e.preventDefault();
            }
            resetFilterPosts();
        }
    });

    // Event delegation for filter input
    var filterInput = document.getElementById('bibsonomyInlineFilter');
    if (filterInput) {
        filterInput.addEventListener('input', filterPosts);
    }
});

function toggleSnippet(btn) {
    let postId = '#' + btn.dataset.post;
    let snippetId = '#' + btn.dataset.snippet;

    // Hide other snippets of the post
    let postSnippets = document.querySelectorAll(postId + ' .bibsonomy-snippet:not(' + snippetId + ')');
    postSnippets.forEach(function(postSnippet) {
        postSnippet.style.display = 'none';
    });

    // Toggle the selected snippet
    let selectedSnippet = document.querySelector(snippetId);
    if (!selectedSnippet.style.display || selectedSnippet.style.display === 'none') {
        selectedSnippet.style.display = 'block';
    } else {
        selectedSnippet.style.display = 'none';
    }
}

function filterPosts() {
    let input = document.querySelector('#bibsonomyInlineFilter');
    let search = input.value;

    if (search) {
        // Hide all headers
        document.querySelectorAll('.bibsonomy-group-header').forEach(function(header) {
            header.style.display = 'none';
        });

        // Only show matching posts
        document.querySelectorAll('.bibsonomy-post').forEach(function(post) {
            let postTxt = post.innerText.toLowerCase();
            if (postTxt.includes(search.toLowerCase())) {
                post.style.display = 'block';
            } else {
                post.style.display = 'none';
            }
        });
    } else {
        resetFilterPosts();
    }
}

function resetFilterPosts() {
    // The inline filter is optional (layout.inlineFilter), the group anchors are not
    let input = document.querySelector('#bibsonomyInlineFilter');
    if (input) {
        input.value = '';
    }

    // Show all headers
    document.querySelectorAll('.bibsonomy-group-header').forEach(function(header) {
        header.style.display = 'block';
    });

    // Show all posts
    document.querySelectorAll('.bibsonomy-post').forEach(function(post) {
        post.style.display = 'block';
    });
}