@props(['status'])
@php($map = ['draft' => 'secondary', 'submitted' => 'info', 'under_review' => 'warning', 'approved' => 'success', 'partially_approved' => 'primary', 'rejected' => 'danger', 'paid' => 'dark', 'active' => 'success', 'inactive' => 'secondary', 'suspended' => 'danger'])
<span class="badge text-bg-{{ $map[$status] ?? 'secondary' }}">{{ str($status)->replace('_', ' ')->title() }}</span>
