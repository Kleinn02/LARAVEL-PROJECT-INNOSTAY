<!-- resources/views/components/ratings-modal.blade.php -->

<div class="modal fade" id="ratingsModal" tabindex="-1" aria-labelledby="ratingsModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Ratings and Comments</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div id="ratingsList">Loading...</div>

        @auth
        <hr>
        <form id="ratingForm">
            @csrf
            <div class="mb-3">
                <label for="rating">Rating:</label>
                <select id="rating" class="form-select" required>
                    <option value="">Select rating</option>
                    @for ($i = 1; $i <= 5; $i++)
                        <option value="{{ $i }}">{{ $i }}</option>
                    @endfor
                </select>
            </div>
            <div class="mb-3">
                <label for="comment">Comment:</label>
                <textarea id="comment" class="form-control" rows="3" placeholder="Write something..."></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Submit</button>
        </form>
        @else
            <p class="text-muted">Please log in to leave a rating.</p>
        @endauth
      </div>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const ratingsList = document.getElementById('ratingsList');

    function loadRatings() {
        fetch('/ratings')
            .then(res => res.json())
            .then(data => {
                if (data.length === 0) {
                    ratingsList.innerHTML = '<p class="text-muted">No comments yet.</p>';
                    return;
                }

                ratingsList.innerHTML = data.map(r => {
                    const date = new Date(r.created_at);
                    const formattedDate = date.toLocaleString('en-US', {
                        year: 'numeric', month: 'long', day: 'numeric',
                        hour: 'numeric', minute: '2-digit',
                        hour12: true
                    });

                    return `
                        <div class="mb-3 border-bottom pb-2">
                            <strong>${r.user.name}</strong>
                            <span class="text-muted ms-2">${formattedDate}</span><br>
                            <span class="text-warning">${'★'.repeat(r.rating)}</span>
                            <p class="mt-1">${r.comment || ''}</p>
                        </div>
                    `;
                }).join('');
            });
    }

    const modal = document.getElementById('ratingsModal');
    modal.addEventListener('show.bs.modal', loadRatings);

    const form = document.getElementById('ratingForm');
    if (form) {
        form.addEventListener('submit', e => {
            e.preventDefault();
            const rating = document.getElementById('rating').value;
            const comment = document.getElementById('comment').value;

            fetch('/ratings', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                },
                body: JSON.stringify({ rating, comment })
            })
            .then(res => res.json())
            .then(() => {
                form.reset();
                loadRatings();
            });
        });
    }
});
</script>

