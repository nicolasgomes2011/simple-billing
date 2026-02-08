@extends('layouts.app')

@section('content')
    <div style="max-width: 720px; margin: 0 auto; padding: 24px;">
        <h1 style="margin-bottom: 16px;">Cadastrar Conta</h1>

        @if (session('success'))
            <div style="padding: 12px; background: #e8ffe8; border: 1px solid #b6f2b6; margin-bottom: 16px;">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div style="padding: 12px; background: #ffe8e8; border: 1px solid #f2b6b6; margin-bottom: 16px;">
                <ul style="margin: 0; padding-left: 18px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('bills.store') }}">
            @csrf

            <div style="margin-bottom: 12px;">
                <label>Descrição</label><br>
                <input
                    type="text"
                    name="description"
                    value="{{ old('description') }}"
                    style="width: 100%; padding: 10px;"
                    placeholder="Ex: Conta de luz - Janeiro"
                    required
                >
            </div>

            <div style="display: flex; gap: 12px; margin-bottom: 12px;">
                <div style="flex: 1;">
                    <label>Valor (R$)</label><br>
                    <input
                        type="number"
                        step="0.01"
                        name="amount"
                        value="{{ old('amount') }}"
                        style="width: 100%; padding: 10px;"
                        placeholder="Ex: 350.90"
                        required
                    >
                </div>

                <div style="flex: 1;">
                    <label>Vencimento</label><br>
                    <input
                        type="date"
                        name="due_date"
                        value="{{ old('due_date') }}"
                        style="width: 100%; padding: 10px;"
                        required
                    >
                </div>
            </div>

            <div style="display: flex; gap: 12px; margin-bottom: 12px;">
                <div style="flex: 1;">
                    <label>Categoria</label><br>
                    <select name="category_id" style="width: 100%; padding: 10px;" required>
                        <option value="">Selecione...</option>
                        @foreach ($categories as $category)
                            <option
                                value="{{ $category->id }}"
                                @selected(old('category_id') == $category->id)
                            >
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div style="flex: 1;">
                    <label>Fornecedor</label><br>
                    <select name="vendor_id" style="width: 100%; padding: 10px;">
                        <option value="">(Opcional) Selecione...</option>
                        @foreach ($vendors as $vendor)
                            <option
                                value="{{ $vendor->id }}"
                                @selected(old('vendor_id') == $vendor->id)
                            >
                                {{ $vendor->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div style="display: flex; gap: 12px; margin-bottom: 12px;">
                <div style="flex: 1;">
                    <label>Recorrência</label><br>
                    <select name="recurrence" style="width: 100%; padding: 10px;">
                        <option value="single" @selected(old('recurrence', 'single') === 'single')>Única</option>
                        <option value="monthly" @selected(old('recurrence') === 'monthly')>Mensal</option>
                        <option value="yearly" @selected(old('recurrence') === 'yearly')>Anual</option>
                    </select>
                </div>

                <div style="flex: 1;">
                    <label>Status</label><br>
                    <select name="status" style="width: 100%; padding: 10px;">
                        <option value="scheduled" @selected(old('status', 'scheduled') === 'scheduled')>Agendada</option>
                        <option value="paid" @selected(old('status') === 'paid')>Paga</option>
                        <option value="overdue" @selected(old('status') === 'overdue')>Atrasada</option>
                        <option value="canceled" @selected(old('status') === 'canceled')>Cancelada</option>
                    </select>
                </div>
            </div>

            <button type="submit" style="padding: 10px 14px; cursor: pointer;">
                Salvar
            </button>
        </form>
    </div>
@endsection
