{{-- Example usage of Card Component --}}

{{-- Basic Card --}}
<x-card title="Basic Card">
    <p>This is a basic card with just a title.</p>
</x-card>

{{-- Card with Title and Subtitle --}}
<x-card title="Card Title" subtitle="Card Subtitle">
    <p>This card has both title and subtitle.</p>
</x-card>

{{-- Card with Custom Header --}}
<x-card>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h6 class="mb-0">Custom Header</h6>
            <x-button variant="outline-primary" size="sm">Action</x-button>
        </div>
    </x-slot>
    <p>This card has a custom header with a button.</p>
</x-card>

{{-- Card with Footer --}}
<x-card title="Card with Footer" :showFooter="true">
    <p>This card has a footer.</p>
    <x-slot name="footer">
        <div class="d-flex justify-content-end gap-2">
            <x-button variant="outline-secondary" size="sm">Cancel</x-button>
            <x-button variant="primary" size="sm">Save</x-button>
        </div>
    </x-slot>
</x-card>

{{-- Card with Custom Classes --}}
<x-card 
    title="Styled Card" 
    class="border-primary shadow-sm" 
    headerClass="bg-primary text-white"
    bodyClass="p-4">
    <p>This card has custom styling.</p>
</x-card>

{{-- Card without Header --}}
<x-card :showHeader="false">
    <p>This card has no header.</p>
</x-card>
