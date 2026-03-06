<div>
    <h1>Laravel Course</h1>

    @foreach ($jobs as $job)

    <div>{{ $job["jobtitle"] }} : {{ $job["salary"] }}</div>
    
    @endforeach
</div>
