@props([
    'title',
    'description',
])

<div class="auth-heading flex w-full flex-col">
    <flux:heading size="xl" level="1">{{ $title }}</flux:heading>
    <flux:subheading>{{ $description }}</flux:subheading>
</div>
