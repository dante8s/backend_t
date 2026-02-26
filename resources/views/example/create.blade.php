<form action="/example/result" method="POST">
    @csrf
    <label>write namber n:</label>
    <input type="number" name="n" required>
    <button type="submit">OK</button>
</form>
