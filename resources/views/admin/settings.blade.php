@extends('layouts.dashboard')
@section('title', 'Pengaturan')
@section('page-title', 'Pengaturan Sekolah')
@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="widget-card p-4">
            <form method="POST" action="{{ route('admin.settings.update') }}">
                @csrf @method('PUT')
                <div class="row g-3">
                    @foreach($settings as $setting)
                    <div class="col-{{ in_array($setting->key, ['school_vision','school_mission','school_address']) ? '12' : 'md-6' }}">
                        <label class="form-label fw-semibold">{{ ucwords(str_replace('_', ' ', $setting->key)) }}</label>
                        @if(in_array($setting->key, ['school_vision','school_mission','school_address']))
                            <textarea name="settings[{{ $setting->key }}]" class="form-control" rows="3">{{ $setting->value }}</textarea>
                        @else
                            <input type="text" name="settings[{{ $setting->key }}]" class="form-control" value="{{ $setting->value }}">
                        @endif
                    </div>
                    @endforeach
                    <div class="col-12"><hr><button type="submit" class="btn-primary-portal"><i class="fas fa-save me-2"></i>Simpan Pengaturan</button></div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
