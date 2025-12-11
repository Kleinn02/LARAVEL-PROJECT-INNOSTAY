@auth
<div class="dark:bg-gray-800 text-white p-6 rounded-xl max-w-2xl mx-auto">
    <form id="dashboardRatingForm" class="space-y-4">
        @csrf

        {{-- Stars --}}
        <div class="flex space-x-1 text-4xl text-white" id="starRating">
            @for ($i = 1; $i <= 5; $i++)
                <span class="cursor-pointer star" data-value="{{ $i }}">&#9734;</span>
            @endfor
        </div>
        <input type="hidden" name="rating" id="selectedRating" required>

        {{-- Comment --}}
        <div>
            <label class="block font-semibold text-lg mb-1" for="reviewComment">Write your review</label>
            <textarea id="reviewComment" class="w-full p-2 rounded-md bg-white text-black" rows="4" placeholder="Write something..." required></textarea>
        </div>

        {{-- Checkbox --}}
        <div class="flex items-start space-x-2 text-sm text-gray-300">
            <input type="checkbox" id="certify" required checked>
            <label for="certify">
                I certify that this review is based on my own experience and is my genuine opinion...
            </label>
        </div>

        {{-- Submit --}}
        <div>
            <button type="submit" class="mx-auto flex max-w-sm items-center bg-black text-white px-6 py-2 rounded-full hover:bg-green-800 transition">Submit review</button>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const stars = document.querySelectorAll('.star');
    const ratingInput = document.getElementById('selectedRating');

    stars.forEach((star, index) => {
        star.addEventListener('click', () => {
            ratingInput.value = star.dataset.value;

            stars.forEach((s, i) => {
                s.innerHTML = i < index + 1 ? '&#9733;' : '&#9734;';
            });
        });
    });

    const form = document.getElementById('dashboardRatingForm');
    form.addEventListener('submit', e => {
        e.preventDefault();
        const rating = ratingInput.value;
        const comment = document.getElementById('reviewComment').value;
        fetch('/ratings', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
            },
            body: JSON.stringify({ rating, comment })
        })
        .then(res => res.json())
        .then(data => {
            alert('Review submitted successfully!');
            form.reset();
            stars.forEach(s => s.innerHTML = '&#9734;');
        });
    });
});
</script>
@else
    <p class="text-center text-muted">Please log in to leave a rating.</p>
@endauth
