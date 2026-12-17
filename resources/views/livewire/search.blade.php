<section style="border: 1px solid #ccc; padding: 1rem; margin-bottom: 1rem;">
    <h2>1. Component with <code>#[Url]</code></h2>
    <p>x = <strong>{{ $x === '' ? '(empty)' : $x }}</strong></p>
    <button wire:click="increment">Click me</button>
    <span>Clicks: {{ $clicks }}</span>
</section>
