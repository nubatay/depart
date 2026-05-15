<x-app-layout>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

    <div class="container mt-4 p-4 bg-white shadow-sm rounded">
        <h2>Student List</h2>

        @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <a href="{{ route('export') }} "class="btn btn-success">Export CSV</a>

        <form action="{{ $edit ? route('update', $edit->id): route('store') }}" method="POST" class="row g-2 mb-4 border p-3 rounded">
            @csrf
            @if($edit)
                @method("PUT")
            @endif

            <div class="col">
                Name <input type="text" name="name" value="{{ old('name', $edit->name ?? '') }}" class="form-control">
            </div>
            <div class="col">
                Subject <input type="text" name="subject" value="{{ old('subject', $edit->subject ?? '') }}" class="form-control">
            </div>
            <div class="col">
                Grade <input type="number" name="grade" value="{{ old('grade', $edit->grade ?? '') }}" class="form-control" step="0.1">
            </div>
            <div class="col">
                Remarks <select name="remarks" class="form-select">
                    <option value="Passed" {{ ($edit->remarks ?? '') == 'Passed' ? 'selected' : '' }}>Passed</option>
                    <option value="Failed" {{ ($edit->remarks ?? '') == 'Failed' ? 'selected' : '' }}>Failed</option>
                    <option value="Incompleted" {{ ($edit->remarks ?? '') == 'Incompleted' ? 'selected' : '' }}>Incompleted</option>
                </select>
            </div>
                @if($edit)
                <button type="submit" class="btn btn-warning w-100">Update</button>
                <a href="{{ route('dashboard') }}" class="btn btn-secondary w-100">Cancel</a>
                @else
                <button type="submit" class="btn btn-primary w-100">Add Student</button>
                @endif
        </form>

        <table class="table">
            <thead>
                <tr>
                <th scope="col">#</th>
                <th scope="col">Name</th>
                <th scope="col">Subject</th>
                <th scope="col">Grade</th>
                <th scope="col">Remarks</th>
                <th scope="col">Action</th>
                </tr>
            </thead>

            <tbody>
                @foreach($students as $s)
                <tr>
                    <td>{{ $s->id }}</td>
                    <td>{{ $s->name }}</td>
                    <td>{{ $s->subject }}</td>
                    <td>{{ $s->grade }}</td>
                    <td>{{ $s->remarks }}</td>
                    <td>
                        <a href="{{ route('dashboard', ['edit_id'=>$s->id]) }}" class="btn btn-warning">Edit</a>
                        <form action="{{ route('delete', $s->id) }}" method="POST" class="d-inline">
                            <button type="submit" class="btn btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>

        </table>
    </div>


</x-app-layout>
