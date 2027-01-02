<div {{ $attributes->class('card relative overflow-x-auto') }}>
    <table class="tbl">
        <thead>{{ $head }}</thead>
        <tbody>{{ $slot }}</tbody>
    </table>
</div>
