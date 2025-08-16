@forelse($links as $link)
    <div class="link-card fade-in">
        <div class="link-header">
            <div>
                <h3 class="link-title">{{ $link->title }}</h3>
                <span class="link-project">{{ $link->project }}</span>
            </div>
            <button class="link-action"><i class="far fa-star"></i></button>
        </div>
        <p class="link-description">{{ $link->description }}</p>
        <a href="{{ $link->url }}" target="_blank" class="link-url">{{ $link->url }}</a>
        <div class="link-actions">
            <button class="link-action"><i class="far fa-edit"></i> Edit</button>
            <button class="link-action"><i class="far fa-trash-alt"></i> Delete</button>
        </div>
    </div>
@empty
    <div class="empty-state-message">
        <img src="https://cdn-icons-png.flaticon.com/512/4076/4076478.png" alt="No links">
        <h3>No links found</h3>
        <p>Try a different title.</p>
    </div>
@endforelse
