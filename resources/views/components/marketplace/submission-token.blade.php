{{-- Lets the server recognise a double click or a re-sent page as the same submission. --}}
<input type="hidden" name="submission_token" value="{{ old('submission_token', (string) \Illuminate\Support\Str::uuid()) }}">
