<div>
    <form method="POST" action="/profile/result">
        @csrf

        <p>
            <label>Meno:</label><br>
            <input type="text" name="name">
        </p>

        <p>
            <label>Email:</label><br>
            <input type="email" name="email">
        </p>

        <p>
            <label>Vek:</label><br>
            <input type="number" name="age">
        </p>

        <p>
            <label>Rola:</label><br>
            <select name="role">
                @foreach ($roles as $value => $label)
                    <option value="{{ $value }}">{{ $label }}</option>
                @endforeach
            </select>
        </p>

        <p>
            <label>Zručnosti:</label><br>
            @foreach ($skills as $skill)
                <label>
                    <input type="checkbox" name="skills[]" value="{{ $skill }}">{{ $skill }}
                </label><br>
            @endforeach
        </p>

        <button type="submit">Odoslať</button>
    </form>


</div>
