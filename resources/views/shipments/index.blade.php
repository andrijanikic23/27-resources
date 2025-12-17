@extends('layout')

@section('content')
    <div class="shipments-container">
        <div class="header">
            <h2>Pošiljke</h2>
            <a href="{{ route('shipments.create') }}" class="btn">Nova pošiljka</a>
        </div>

        @if($shipments->isEmpty())
            <div class="alert">
                Trenutno nema pošiljki. <a href="{{ route('shipments.create') }}">Dodaj prvu pošiljku</a>
            </div>
        @else
            <div class="grid">
                @foreach($shipments as $shipment)
                    @php
                        $statusColors = [
                            'pending' => '#6c757d',
                            'active'  => '#28a745',
                            'done'    => '#007bff',
                            'cancel'  => '#dc3545',
                        ];
                        $color = $statusColors[$shipment->status] ?? '#343a40';
                    @endphp
                    <div class="card">
                        <div class="card-header">
                            <h3 class="title">{{ $shipment->title }}</h3>
                            <span class="badge" style="background-color: {{ $color }}">{{ strtoupper($shipment->status) }}</span>
                        </div>
                        <div class="card-body">
                            <p><strong>Od:</strong> {{ $shipment->from_city }}, {{ $shipment->from_country }}</p>
                            <p><strong>Do:</strong> {{ $shipment->to_city }}, {{ $shipment->to_country }}</p>
                            <p class="details">{{ \Illuminate\Support\Str::limit($shipment->details, 120, '...') }}</p>
                        </div>
                        <div class="card-footer">
                            <span class="price">{{ number_format($shipment->price, 0, ',', '.') }} RSD</span>
                            <div class="actions">
                                <a href="{{ route('shipments.show', ['shipment' => $shipment->id]) }}" class="btn-small">Detalji</a>
                                <a href="{{ route('shipments.edit', $shipment) }}" class="btn-small edit">Izmeni</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <style>
        .shipments-container {
            padding: 20px;
            max-width: 1200px;
            margin: auto;
            font-family: Arial, sans-serif;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .header h2 {
            margin: 0;
        }

        .btn {
            background-color: #007bff;
            color: white;
            text-decoration: none;
            padding: 8px 14px;
            border-radius: 6px;
            transition: background 0.3s;
        }

        .btn:hover {
            background-color: #0056b3;
        }

        .alert {
            background-color: #fff3cd;
            color: #856404;
            padding: 14px 18px;
            border-radius: 6px;
            border: 1px solid #ffeeba;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
        }

        .card {
            display: flex;
            flex-direction: column;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.15);
            transition: transform 0.2s, box-shadow 0.2s;
            background: #fefefe;
            border-left: 6px solid #007bff; /* vidljiva linija za separaciju */
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.25);
        }

        .card-header {
            padding: 14px 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: #f1f1f1;
            border-bottom: 1px solid #ddd;
        }

        .title {
            font-size: 16px;
            font-weight: 600;
            margin: 0;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .badge {
            padding: 5px 10px;
            border-radius: 12px;
            color: #fff;
            font-size: 12px;
        }

        .card-body {
            padding: 16px;
            flex-grow: 1;
            border-bottom: 1px solid #eee;
            background-color: #fff;
        }

        .details {
            color: #555;
            margin-top: 10px;
        }

        .card-footer {
            padding: 12px 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: #f9f9f9;
        }

        .price {
            font-weight: bold;
            font-size: 15px;
            color: #222;
        }

        .actions {
            display: flex;
            gap: 8px;
        }

        .btn-small {
            text-decoration: none;
            padding: 5px 10px;
            border-radius: 5px;
            font-size: 12px;
            background-color: #007bff;
            color: white;
            transition: background 0.3s;
        }

        .btn-small.edit {
            background-color: #6c757d;
        }

        .btn-small:hover {
            opacity: 0.85;
        }

        @media(max-width: 576px){
            .header {
                flex-direction: column;
                align-items: flex-start;
                gap: 12px;
            }
        }
    </style>
@endsection
