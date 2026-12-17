<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Livewire malformed query string repro</title>
</head>
<body style="font-family: sans-serif; max-width: 40rem; margin: 2rem auto;">
    <h1>Livewire malformed query string repro</h1>

    <p>
        <a href="/?x=20%25off">/?x=20%25off</a> (valid escape) |
        <a href="/?x=20%off">/?x=20%off</a> (stray %)
    </p>

    <livewire:search />

    <livewire:counter />

    <section x-data="{ open: false }" style="border: 1px solid #ccc; padding: 1rem;">
        <h2>3. Plain Alpine element</h2>
        <button x-on:click="open = ! open">Toggle</button>
        <span x-text="open ? 'Open' : 'Closed'">Alpine has not started</span>
    </section>
</body>
</html>
