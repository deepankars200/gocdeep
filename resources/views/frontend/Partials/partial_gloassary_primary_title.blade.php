{{-- <li class="list-group-item active" aria-current="true">A</li>
<span class="scrollbar-list">
    <li class="list-group-item cursor-pointer">A/B Testing</li>
    <li class="list-group-item cursor-pointer">Account</li>
    <li class="list-group-item cursor-pointer">Account Management</li>
    <li class="list-group-item cursor-pointer">Account</li>
    <li class="list-group-item cursor-pointer">Account Management</li>
    <li class="list-group-item cursor-pointer">Account</li>
    <li class="list-group-item cursor-pointer">Account Management</li>
    <li class="list-group-item cursor-pointer">Account</li>
    <li class="list-group-item cursor-pointer">Account Management</li>
    <li class="list-group-item cursor-pointer">Account</li>
    <li class="list-group-item cursor-pointer">Account Management</li>
    <li class="list-group-item cursor-pointer">Account</li>
    <li class="list-group-item cursor-pointer">Account Management</li>
    <li class="list-group-item cursor-pointer">Account</li>
    <li class="list-group-item cursor-pointer">Account Management</li>
    <li class="list-group-item cursor-pointer">Account</li>
    <li class="list-group-item cursor-pointer">Account Management</li>
    <li class="list-group-item cursor-pointer">Account</li>
    <li class="list-group-item cursor-pointer">Account Management</li>
</span> --}}


<ul class="list-group mt-3 shadow" id="gloassary_primary_title">
    <li class="list-group-item active" aria-current="true">
        {{ $selectedLetter }}</li>
    <span class="scrollbar-list">
        @forelse ($glossaries as $glossary)
            <li class="list-group-item cursor-pointer">
                <a href="javascript:void(0);" class="glossary-title-link"
                    data-target="{{ Str::slug($glossary->gloassary_title) }}">
                    {{ $glossary->gloassary_title }}
                </a>
            </li>
        @empty
            <li class="list-group-item text-muted">No items found</li>
        @endforelse
    </span>
</ul>
