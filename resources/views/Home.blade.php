<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css">
</head>

<body>
    @include('layouts.navbar')

    <h1>Home</h1>



    <div class="container mt-5">

        <div class="row justify-content-center">
            <div class="col-md-10">

                <div class="card shadow-sm border rounded-3">
                    <div class="card-body p-3">

                        <!-- Note Form -->
                        <form action="{{ isset($note) ? route('note.update', $note) : route('note.save') }}" method="POST">
                            @csrf
                            @if(isset($note))
                                @method('PUT')
                            @endif

                            <div class="row align-items-end">

                                <div class="col-md-10 mb-3">
                                    <label for="note" class="form-label fw-semibold">
                                        Note
                                    </label>

                                    <input
                                        type="text"
                                        name="note"
                                        id="note"
                                        class="form-control @error('note') is-invalid @enderror"
                                        placeholder="Enter your note"
                                        value="{{ old('note', $note->note ?? '') }}"
                                        required>
                                    @error('note')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-2 mb-3">
                                    <button type="submit"
                                        class="btn btn-success w-100">
                                        {{ isset($note) ? 'Update' : 'Save' }}
                                    </button>
                                </div>

                            </div>
                            @if(isset($note))
                                <a href="{{ route('home') }}" class="btn btn-link text-decoration-none p-0">Cancel edit</a>
                            @endif
                        </form>

                        <hr>

                        <!-- Notes Table -->
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">

                                <thead>
                                    <tr>
                                        <th class="w-50">Note</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($notes as $note)
                                    <tr>
                                        <td>{{ $note->note }}</td>

                                        <td>
                                            <form action="{{ route('note.delete', $note) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-link text-danger text-decoration-none p-0 align-baseline">
                                                    Delete
                                                </button>
                                            </form>

                                            |

                                            <a href="{{ route('edit', ['note' => $note->id]) }}" class="text-primary text-decoration-none">
                                                Edit
                                            </a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>

                            </table>
                        </div>

                    </div>
                </div>

            </div>
        </div>

    </div>


</body>


</html>