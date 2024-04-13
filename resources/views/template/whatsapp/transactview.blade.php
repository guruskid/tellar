@foreach ($transactions as $transaction)
Transaction ID: {{ $transaction->order_id }}
Amount: @currency($transaction->amount)
{{-- {{ "\n" }} Add a line break for the amount --}}
Email: {{ $transaction->email }}
Status: @if ($transaction->status === 'success')
    {!! '✅' !!} {{-- Success icon --}}
@elseif ($transaction->status === 'failure')
    {!! '❌' !!} {{-- Failure icon --}}
@else
    {!! '⏳' !!} {{-- Pending icon --}}
@endif
Type: {{ $transaction->type }}
Date: {{ \Carbon\Carbon::parse($transaction->paid_at)->diffForHumans() }}

{{-- Add a line break between each transaction details --}}
{{ "\n" }}
@endforeach
