@include('partials.errors')
<div class="form-grid">
    <label>{{ __('Name') }}<input name="name" value="{{ old('name', $supplier->name) }}" required maxlength="255"></label>
    <label>{{ __('Email') }}<input type="email" name="email" value="{{ old('email', $supplier->email) }}" maxlength="255"></label>
    <label>{{ __('Phone') }}<input name="phone" value="{{ old('phone', $supplier->phone) }}" maxlength="40"></label>
</div>
