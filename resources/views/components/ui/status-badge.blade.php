@props(['status'])
@php($map = ['draft' => 'neutral', 'submitted' => 'info', 'under_review' => 'warning', 'approved' => 'success', 'partially_approved' => 'primary', 'rejected' => 'danger', 'paid' => 'dark', 'active' => 'success', 'inactive' => 'neutral', 'suspended' => 'danger'])
<span class="aidplus-status-badge tone-{{ $map[$status] ?? 'neutral' }}">
    <span class="aidplus-status-dot" aria-hidden="true"></span>
    <span>{{ str($status)->replace('_', ' ')->title() }}</span>
</span>
