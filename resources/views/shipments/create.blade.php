@php use Illuminate\Support\Facades\Auth; @endphp
@extends('layout')

@section('content')
    <div class="form-container">
        <h2>Dodaj / Izmeni pošiljku</h2>

        <form action="{{ isset($shipment) ? route('shipments.update', $shipment) : route('shipments.store') }}"
              enctype="multipart/form-data" method="POST">
            @csrf
            @if(isset($shipment))
                @method('PUT')
            @endif

            <div class="form-group">
                <label for="title">Naslov</label>
                <input type="text" name="title" id="title" value="{{ old('title', $shipment->title ?? '') }}"
                       maxlength="128" required>
                @error('title')
                <span class="error-msg">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="from_city">Grad polaska</label>
                <input type="text" name="from_city" id="from_city"
                       value="{{ old('from_city', $shipment->from_city ?? '') }}" maxlength="64" required>
                @error('from_city')
                <span class="error-msg">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="from_country">Država polaska</label>
                <input type="text" name="from_country" id="from_country"
                       value="{{ old('from_country', $shipment->from_country ?? '') }}" maxlength="64" required>
                @error('from_country')
                <span class="error-msg">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="to_city">Grad destinacije</label>
                <input type="text" name="to_city" id="to_city" value="{{ old('to_city', $shipment->to_city ?? '') }}"
                       maxlength="64" required>
                @error('to_city')
                <span class="error-msg">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="to_country">Država destinacije</label>
                <input type="text" name="to_country" id="to_country"
                       value="{{ old('to_country', $shipment->to_country ?? '') }}" maxlength="64" required>
                @error('to_country')
                <span class="error-msg">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="price">Cena (RSD)</label>
                <input type="number" name="price" id="price" value="{{ old('price', $shipment->price ?? '') }}" min="1"
                       required>
                @error('price')
                <span class="error-msg">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="status">Status</label>
                <select name="status" id="status" required>
                    @foreach(\App\Models\Shipment::ALLOWED_STATUSES as $status)
                        <option
                            value="{{ $status }}" {{ old('status', $shipment->status ?? '') == $status ? 'selected' : '' }}>{{ $status }}</option>
                    @endforeach
                </select>
                @error('status')
                <span class="error-msg">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="documents">Dokumenta</label>
                <input type="file" name="documents[]" multiple required>
            </div>

            <div class="form-group">
                <label for="client_id">Redni broj klijenta</label>
                <input type="number" name="client_id" id="client_id" value="{{ old('client_id') }}" min="1"
                       required>
            </div>

            <div class="form-group">
                <label for="details">Detalji</label>
                <textarea name="details" id="details" rows="5"
                          required>{{ old('details', $shipment->details ?? '') }}</textarea>
                @error('details')
                <span class="error-msg">{{ $message }}</span>
                @enderror
            </div>

            <input name="user_id" type="hidden" value="{{ Auth::user()->id }}">

            <div class="form-group">
                <button type="submit"
                        class="btn-submit">{{ isset($shipment) ? 'Sačuvaj izmene' : 'Dodaj pošiljku' }}</button>
            </div>
        </form>
    </div>

    <style>
        .form-container {
            max-width: 600px;
            margin: 30px auto;
            padding: 25px;
            background: #f9f9f9;
            border-radius: 10px;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
            font-family: Arial, sans-serif;
        }

        .form-container h2 {
            text-align: center;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 15px;
            display: flex;
            flex-direction: column;
        }

        .form-group label {
            margin-bottom: 6px;
            font-weight: bold;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            padding: 8px 10px;
            border-radius: 6px;
            border: 1px solid #ccc;
            font-size: 14px;
            width: 100%;
            box-sizing: border-box;
            transition: border 0.2s;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            border-color: #007bff;
            outline: none;
        }

        textarea {
            resize: vertical;
        }

        .btn-submit {
            width: 100%;
            padding: 10px 0;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.3s;
        }

        .btn-submit:hover {
            background-color: #0056b3;
        }

        /* Stil za poruke greške */
        .error-msg {
            color: #dc3545;
            font-size: 13px;
            margin-top: 4px;
        }

        @media (max-width: 576px) {
            .form-container {
                padding: 20px;
            }
        }
    </style>
@endsection
