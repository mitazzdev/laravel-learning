@csrf

<div class="form-grid">
    <label>
        Project name
        <input name="name" value="{{ old('name', $project->name ?? '') }}" required>
        @error('name') <span class="error">{{ $message }}</span> @enderror
    </label>

    <label>
        Client name
        <input name="client_name" value="{{ old('client_name', $project->client_name ?? '') }}" required>
        @error('client_name') <span class="error">{{ $message }}</span> @enderror
    </label>

    <label>
        Contact email
        <input type="email" name="contact_email" value="{{ old('contact_email', $project->contact_email ?? '') }}" required>
        @error('contact_email') <span class="error">{{ $message }}</span> @enderror
    </label>

    <label>
        Deadline
        <input type="date" name="deadline" value="{{ old('deadline', isset($project) && $project->deadline ? $project->deadline->format('Y-m-d') : '') }}">
        @error('deadline') <span class="error">{{ $message }}</span> @enderror
    </label>

    <label>
        Status
        <select name="status" required>
            @foreach ($statusOptions as $value => $label)
                <option value="{{ $value }}" @selected(old('status', $project->status ?? 'planning') === $value)>
                    {{ $label }}
                </option>
            @endforeach
        </select>
        @error('status') <span class="error">{{ $message }}</span> @enderror
    </label>

    <label>
        Priority
        <select name="priority" required>
            @foreach ($priorityOptions as $value => $label)
                <option value="{{ $value }}" @selected(old('priority', $project->priority ?? 'medium') === $value)>
                    {{ $label }}
                </option>
            @endforeach
        </select>
        @error('priority') <span class="error">{{ $message }}</span> @enderror
    </label>

    <label class="full">
        Progress
        <input type="number" name="progress" min="0" max="100" value="{{ old('progress', $project->progress ?? 0) }}" required>
        @error('progress') <span class="error">{{ $message }}</span> @enderror
    </label>

    <label class="full">
        Summary
        <textarea name="summary" required>{{ old('summary', $project->summary ?? '') }}</textarea>
        @error('summary') <span class="error">{{ $message }}</span> @enderror
    </label>
</div>

<div class="actions">
    <button class="button" type="submit">{{ $buttonText }}</button>
    <a class="link-button secondary" href="{{ route('client-projects.index') }}">Cancel</a>
</div>
