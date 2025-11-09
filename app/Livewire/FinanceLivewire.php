<?php

namespace App\Livewire;

use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class FinanceLivewire extends Component
{
    use WithPagination, WithFileUploads;

    protected $paginationTheme = 'bootstrap';

    public $auth;

    // Form fields (add/edit)
    public $trxId;
    public $type = 'income';
    public $title;
    public $amount;
    public $transacted_at;
    public $description;
    public $receiptFile;      // upload baru (add/edit)
    public $oldReceiptPath;   // path lama (edit)
    public $confirmDeleteTitle;

    // Filters
    public $search = '';
    public $filterType = 'all';
    public $dateFrom;
    public $dateTo;
    public $minAmount;
    public $maxAmount;

    protected $queryString = [
        'search' => ['except' => ''],
        'filterType' => ['except' => 'all'],
        'dateFrom' => ['except' => ''],
        'dateTo' => ['except' => ''],
        'minAmount' => ['except' => ''],
        'maxAmount' => ['except' => '']
    ];

    public function mount()
    {
        $this->auth = Auth::user();
        $this->transacted_at = date('Y-m-d');
    }

    public function updating($name, $value)
    {
        // reset ke halaman 1 saat filter berubah
        $this->resetPage();
    }

    public function render()
    {
        $q = Transaction::where('user_id', $this->auth->id);

        if ($this->search !== '') {
            $q->where(function ($qq) {
                $qq->where('title', 'like', '%'.$this->search.'%')
                   ->orWhere('description', 'like', '%'.$this->search.'%');
            });
        }

        if ($this->filterType !== 'all') {
            $q->where('type', $this->filterType);
        }

        if ($this->dateFrom) {
            $q->whereDate('transacted_at', '>=', $this->dateFrom);
        }
        if ($this->dateTo) {
            $q->whereDate('transacted_at', '<=', $this->dateTo);
        }

        if ($this->minAmount !== null && $this->minAmount !== '') {
            $q->where('amount', '>=', (float)$this->minAmount);
        }
        if ($this->maxAmount !== null && $this->maxAmount !== '') {
            $q->where('amount', '<=', (float)$this->maxAmount);
        }

        $transactions = $q->orderBy('transacted_at', 'desc')
                          ->orderBy('created_at', 'desc')
                          ->paginate(20);

        // Data statistik (untuk ApexCharts)
        $stats = $this->buildStats();

        return view('livewire.finance-livewire', [
            'transactions' => $transactions,
            'stats' => $stats,
        ]);
    }

    // =====================
    // CRUD
    // =====================
    protected function rules()
    {
        return [
            'type' => 'required|in:income,expense',
            'title' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'transacted_at' => 'required|date',
            'description' => 'nullable|string',
            'receiptFile' => 'nullable|image|max:2048',
        ];
    }

    public function resetForm()
    {
        $this->trxId = null;
        $this->type = 'income';
        $this->title = '';
        $this->amount = '';
        $this->transacted_at = date('Y-m-d');
        $this->description = '';
        $this->receiptFile = null;
        $this->oldReceiptPath = null;
        $this->confirmDeleteTitle = null;
        $this->resetValidation();
    }

    public function addTransaction()
    {
        $this->validate();

        $path = null;
        if ($this->receiptFile) {
            $filename = $this->auth->id.'_'.now()->format('YmdHis').'.'.$this->receiptFile->getClientOriginalExtension();
            $path = $this->receiptFile->storeAs('receipts', $filename, 'public');
        }

        Transaction::create([
            'user_id' => $this->auth->id,
            'type' => $this->type,
            'title' => $this->title,
            'amount' => $this->amount,
            'transacted_at' => $this->transacted_at,
            'description' => $this->description,
            'receipt' => $path,
        ]);

        $this->dispatch('swal:success', message: 'Data berhasil ditambahkan');
        $this->dispatch('closeModal', id: 'addTrxModal');
        $this->resetForm();
    }

    public function prepareEdit($id)
    {
        $trx = Transaction::where('user_id', $this->auth->id)->where('id', $id)->first();
        if (!$trx) return;

        $this->trxId = $trx->id;
        $this->type = $trx->type;
        $this->title = $trx->title;
        $this->amount = $trx->amount;
        $this->transacted_at = date('Y-m-d', strtotime($trx->transacted_at));
        $this->description = $trx->description;
        $this->oldReceiptPath = $trx->receipt;

        $this->dispatch('showModal', id: 'editTrxModal');
    }

    public function updateTransaction()
    {
        $this->validate();

        $trx = Transaction::where('user_id', $this->auth->id)->where('id', $this->trxId)->first();
        if (!$trx) {
            $this->dispatch('swal:error', message: 'Data tidak ditemukan');
            return;
        }

        // handle receipt
        if ($this->receiptFile) {
            if ($trx->receipt && Storage::disk('public')->exists($trx->receipt)) {
                Storage::disk('public')->delete($trx->receipt);
            }
            $filename = $this->auth->id.'_'.now()->format('YmdHis').'.'.$this->receiptFile->getClientOriginalExtension();
            $trx->receipt = $this->receiptFile->storeAs('receipts', $filename, 'public');
        }

        $trx->type = $this->type;
        $trx->title = $this->title;
        $trx->amount = $this->amount;
        $trx->transacted_at = $this->transacted_at;
        $trx->description = $this->description;
        $trx->save();

        $this->dispatch('swal:success', message: 'Data berhasil diubah');
        $this->dispatch('closeModal', id: 'editTrxModal');
        $this->resetForm();
    }

    public function prepareDelete($id)
    {
        $trx = Transaction::where('user_id', $this->auth->id)->where('id', $id)->first();
        if (!$trx) return;

        $this->trxId = $trx->id;
        $this->confirmDeleteTitle = $trx->title;

        $this->dispatch('showModal', id: 'deleteTrxModal');
    }

    public function deleteTransaction()
    {
        $trx = Transaction::where('user_id', $this->auth->id)->where('id', $this->trxId)->first();
        if (!$trx) return;

        if ($this->confirmDeleteTitle !== $trx->title) {
            $this->addError('confirmDeleteTitle', 'Judul konfirmasi tidak sesuai.');
            return;
        }

        if ($trx->receipt && Storage::disk('public')->exists($trx->receipt)) {
            Storage::disk('public')->delete($trx->receipt);
        }
        $trx->delete();

        $this->dispatch('swal:success', message: 'Data berhasil dihapus');
        $this->dispatch('closeModal', id: 'deleteTrxModal');
        $this->resetForm();
    }

    // =====================
    // Statistik (ApexCharts)
    // =====================
    private function buildStats(): array
    {
        // total income & expense
        $base = Transaction::where('user_id', $this->auth->id);

        $totalIncome = (clone $base)->where('type', 'income')->sum('amount') ?: 0;
        $totalExpense = (clone $base)->where('type', 'expense')->sum('amount') ?: 0;

        // 6 bulan terakhir: label & series per bulan
        $labels = [];
        $seriesIncome = [];
        $seriesExpense = [];

        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $labels[] = $month->format('M Y');

            $income = (clone $base)
                ->where('type', 'income')
                ->whereMonth('transacted_at', $month->month)
                ->whereYear('transacted_at', $month->year)
                ->sum('amount') ?: 0;

            $expense = (clone $base)
                ->where('type', 'expense')
                ->whereMonth('transacted_at', $month->month)
                ->whereYear('transacted_at', $month->year)
                ->sum('amount') ?: 0;

            $seriesIncome[] = (float)$income;
            $seriesExpense[] = (float)$expense;
        }

        return [
            'totals' => [
                'income' => (float)$totalIncome,
                'expense' => (float)$totalExpense,
                'balance' => (float)($totalIncome - $totalExpense),
            ],
            'labels' => $labels,
            'seriesIncome' => $seriesIncome,
            'seriesExpense' => $seriesExpense,
        ];
    }
}
