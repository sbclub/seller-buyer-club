@extends('marketplace.layouts.app')

@section('title', 'Request a Quote')
@section('meta_description', 'Send one bulk sports goods request to the SBC team. No account needed.')

@php
    $user = auth()->user();
    $selectedCategory = old('category_id', $categoryId);
    $searchContext = old('search_context', $search);
@endphp

@section('content')
    <section class="sbc-page-hero sbc-page-hero--compact">
        <div class="container">
            <h1>Request a Quote</h1>
            <p>Tell us what you need. No account is needed, and the SBC team handles the contact with manufacturers.</p>
        </div>
    </section>

    <div class="container pb-5">
        <div class="row g-4">
            <div class="col-lg-8">
                @include('marketplace.partials.submission-receipt')

                <div class="sbc-info-block">
                    @if($errors->any())
                        <div class="alert alert-danger" role="alert">Please check the fields marked in red.</div>
                    @endif
                    <form method="POST" action="{{ route('quote.store') }}">
                        @csrf
                        <x-marketplace.submission-token />

                        @if($product)
                            <input type="hidden" name="product" value="{{ $product->slug }}">
                            <div class="sbc-pdp-modal-product mb-4">
                                <div class="fw-semibold">{{ $product->name }}</div>
                                @include('marketplace.products._facts')
                                <a class="small" href="{{ route('quote.create') }}">Ask about something else</a>
                            </div>
                        @else
                            @if(filled($searchContext))
                                <div class="alert alert-light border">You searched for “{{ $searchContext }}”. We will pass this on.</div>
                                <input type="hidden" name="search_context" value="{{ $searchContext }}">
                            @endif
                            <div class="mb-3">
                                <label class="form-label" for="category_id">Sport or category</label>
                                <select id="category_id" name="category_id" class="form-select @error('category_id') is-invalid @enderror">
                                    <option value="">Not sure, or several</option>
                                    @foreach($categories as $sport)
                                        <optgroup label="{{ $sport->name }}">
                                            <option value="{{ $sport->id }}" @selected($selectedCategory === $sport->id)>{{ $sport->name }} (any)</option>
                                            @foreach($sport->children as $child)
                                                <option value="{{ $child->id }}" @selected($selectedCategory === $child->id)>{{ $child->name }}</option>
                                            @endforeach
                                        </optgroup>
                                    @endforeach
                                </select>
                                @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        @endif

                        <div class="mb-3">
                            <label class="form-label" for="message">What do you need? <span class="text-danger">*</span></label>
                            <textarea id="message" name="message" rows="5" maxlength="5000" required class="form-control @error('message') is-invalid @enderror" placeholder="Product, size, grade, material, printing, delivery city and date">{{ old('message') }}</textarea>
                            @error('message')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label" for="quantity">Quantity (units)</label>
                                <input id="quantity" name="quantity" type="number" min="1" step="1" class="form-control @error('quantity') is-invalid @enderror" value="{{ old('quantity', $product?->moq) }}">
                                @error('quantity')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="company_name">Company</label>
                                <input id="company_name" name="company_name" maxlength="255" autocomplete="organization" class="form-control @error('company_name') is-invalid @enderror" value="{{ old('company_name', $user?->buyer?->company_name) }}">
                                @error('company_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="contact_name">Your name <span class="text-danger">*</span></label>
                                <input id="contact_name" name="contact_name" maxlength="255" autocomplete="name" required class="form-control @error('contact_name') is-invalid @enderror" value="{{ old('contact_name', $user?->name) }}">
                                @error('contact_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="contact_phone">Phone <span class="text-danger">*</span></label>
                                <input id="contact_phone" name="contact_phone" type="tel" autocomplete="tel" required pattern="{{ \App\Rules\PhoneNumber::HTML_PATTERN }}" title="{{ \App\Rules\PhoneNumber::HINT }}" class="form-control @error('contact_phone') is-invalid @enderror" value="{{ old('contact_phone', $user?->phone) }}">
                                @error('contact_phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="contact_email">Email <span class="text-danger">*</span></label>
                                <input id="contact_email" name="contact_email" type="email" maxlength="255" autocomplete="email" required class="form-control @error('contact_email') is-invalid @enderror" value="{{ old('contact_email', $user?->email) }}">
                                @error('contact_email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <button class="btn btn-sbc-accent btn-lg mt-4">Send request</button>
                    </form>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="sbc-info-block">
                    <h2 class="h5 fw-bold">What happens next</h2>
                    <ol class="mb-3 ps-3">
                        <li class="mb-2">You get a reference number straight away.</li>
                        <li class="mb-2">The SBC team checks your request with verified manufacturers.</li>
                        <li>SBC replies to you with the price, minimum quantity and lead time.</li>
                    </ol>
                    <p class="small text-muted mb-0">Your phone and email are seen by SBC staff only. They are not passed to manufacturers.</p>
                </div>
            </div>
        </div>
    </div>
@endsection
