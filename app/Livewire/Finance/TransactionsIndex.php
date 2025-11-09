<?php

namespace App\Livewire\Finance;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class TransactionsIndex extends Component
{
    use WithPagination, WithFileUploads;

    // Pakai Bootstrap untuk pagination
    protected $paginationTheme = 'bootstrap';

    // Simpan state filter ke URL
    protected $queryString = [
        'search'         => ['except' => ''],
        'filterType'     => ['except' => ''],
        'filterDateFrom' => ['except' => ''],
        'filterDateTo'   => ['except' => ''],
        'min'            => ['except' => null],
        'max'            => ['except' => null],
    ];

    // AUTH
    public $auth;

    // Filter + pencarian
    public $search = '';
    public $filterType = '';
    public $filterDateFrom = '';
    public $filterDateTo = '';
    public $min;
    public $max;

    // Form create
    public $createTitle = '';
    public $createType = 'expense';
    public $createCategory = '';
    public $createAmount;
    public $createDate = '';
    public $createNotes = '';
    public $createReceipt;

    // Form edit
    public $editId;
    public $editTitle = '';
    public $editType = 'expense';
    public $editCategory = '';
    public $editAmount;
    public $editDate = '';
    public $editNotes = '';
    public $editReceipt;

    // Konfirmasi delete
    public $deleteId;
    public $deleteTitle;
    public $deleteConfirm;

    /* =========================
     |           LIFECYCLE
     ==========================*/
    public function mount(): void
    {
        $this->auth = Auth::user();
        if (!$this->auth) {
            // Pastikan route-group kamu sudah pakai middleware auth.
            abort(403);
        }
        $this->createDate = now()->toDateString();
    }

    /* =========================
     |        VALIDATION
     ==========================*/
    protected function rulesCreate(): array
    {
        return [
            'createTitle'   => 'required|string|max:255',
            'createType'    => 'required|in:income,expense',
            'createAmount'  => 'required|numeric|min:0',
            'createDate'    => 'required|date',
            'createReceipt' => 'nullable|image|max:2048',
        ];
    }

    protected function rulesEdit(): array
    {
        return [
            'editTitle'   => 'required|string|max:255',
            'editType'    => 'required|in:income,expense',
            'editAmount'  => 'required|numeric|min:0',
            'editDate'    => 'required|date',
            'editReceipt' => 'nullable|image|max:2048',
        ];
    }

    /* =========================
     |        UPDATING HOOKS
     ==========================*/
    public function updatingSearch()        { $this->resetPage(); }
    public function updatingFilterType()    { $this->resetPage(); }
    public function updatingFilterDateFrom(){ $this->resetPage(); }
    public function updatingFilterDateTo()  { $this->resetPage(); }
    public function updatingMin()           { $this->resetPage(); }
    public function updatingMax()           { $this->resetPage(); }

    /* =========================
     |          RENDER
     ==========================*/
    public function render()
    {
        $filters = [
            'type'      => $this->filterType,
            'date_from' => $this->filterDateFrom,
            'date_to'   => $this->filterDateTo,
            'min'       => $this->min,
            'max'       => $this->max,
        ];

        $tx = Transaction::owned($this->auth->id)
            ->search($this->search)
            ->filter($filters)
            ->orderBy('date', 'desc')->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('livewire.finance.transactions-index', [
            'tx' => $tx,
        ]);
    }

    /* =========================
     |          CREATE
     ==========================*/
    public function create(): void
    {
        $this->validate($this->rulesCreate());

        $path = null;
        try {
            if ($this->createReceipt) {
                $filename = $this->auth->id . '_' . now()->format('YmdHis') . '.' . $this->createReceipt->getClientOriginalExtension();
                $path = $this->createReceipt->storeAs('receipts', $filename, 'public');
            }
        } catch (\Throwable $e) {
            $this->dispatch('swal', title: 'Gagal', text: 'Upload bukti gagal: '.$e->getMessage(), icon: 'error');
            return;
        }

        Transaction::create([
            'user_id'  => $this->auth->id,
            'title'    => $this->createTitle,
            'type'     => $this->createType,
            'category' => $this->createCategory,
            'amount'   => $this->createAmount,
            'date'     => $this->createDate,
            'notes'    => $this->createNotes,
            'receipt'  => $path,
        ]);

        $this->resetCreateForm();
        $this->dispatch('closeModal', id: 'createTxModal');
        $this->dispatch('swal', title: 'Berhasil', text: 'Transaksi ditambahkan', icon: 'success');
    }

    protected function resetCreateForm(): void
    {
        $this->reset(['createTitle','createCategory','createAmount','createNotes','createReceipt']);
        $this->createType = 'expense';
        $this->createDate = now()->toDateString();
    }

    /* =========================
     |           EDIT
     ==========================*/
    public function prepareEdit(int $id): void
    {
        $t = Transaction::owned($this->auth->id)->find($id);
        if (!$t) {
            $this->dispatch('swal', title: 'Gagal', text: 'Data tidak ditemukan.', icon: 'error');
            return;
        }

        $this->editId       = $t->id;
        $this->editTitle    = $t->title;
        $this->editType     = $t->type;
        $this->editCategory = $t->category;
        $this->editAmount   = $t->amount;
        $this->editDate     = $t->date?->format('Y-m-d');
        $this->editNotes    = $t->notes;

        $this->dispatch('showModal', id: 'editTxModal');
    }

    public function update(): void
    {
        $this->validate($this->rulesEdit());

        $t = Transaction::owned($this->auth->id)->find($this->editId);
        if (!$t) {
            $this->dispatch('swal', title: 'Gagal', text: 'Data tidak ditemukan.', icon: 'error');
            return;
        }

        if ($this->editReceipt) {
            try {
                if ($t->receipt && Storage::disk('public')->exists($t->receipt)) {
                    Storage::disk('public')->delete($t->receipt);
                }
                $filename = $this->auth->id . '_' . now()->format('YmdHis') . '.' . $this->editReceipt->getClientOriginalExtension();
                $t->receipt = $this->editReceipt->storeAs('receipts', $filename, 'public');
            } catch (\Throwable $e) {
                $this->dispatch('swal', title: 'Gagal', text: 'Upload bukti gagal: '.$e->getMessage(), icon: 'error');
                return;
            }
        }

        $t->fill([
            'title'    => $this->editTitle,
            'type'     => $this->editType,
            'category' => $this->editCategory,
            'amount'   => $this->editAmount,
            'date'     => $this->editDate,
            'notes'    => $this->editNotes,
        ])->save();

        $this->resetEditForm();
        $this->dispatch('closeModal', id: 'editTxModal');
        $this->dispatch('swal', title: 'Berhasil', text: 'Transaksi diperbarui', icon: 'success');
    }

    protected function resetEditForm(): void
    {
        $this->reset(['editId','editTitle','editType','editCategory','editAmount','editDate','editNotes','editReceipt']);
        $this->editType = 'expense';
    }

    /* =========================
     |          DELETE
     ==========================*/
    public function prepareDelete(int $id): void
    {
        $t = Transaction::owned($this->auth->id)->find($id);
        if (!$t) {
            $this->dispatch('swal', title: 'Gagal', text: 'Data tidak ditemukan.', icon: 'error');
            return;
        }

        $this->deleteId    = $t->id;
        $this->deleteTitle = $t->title;

        $this->dispatch('showModal', id: 'deleteTxModal');
    }

    public function delete(): void
    {
        $t = Transaction::owned($this->auth->id)->find($this->deleteId);
        if (!$t) {
            $this->dispatch('swal', title: 'Gagal', text: 'Data tidak ditemukan.', icon: 'error');
            return;
        }

        if ($this->deleteConfirm !== $this->deleteTitle) {
            $this->addError('deleteConfirm', 'Konfirmasi judul tidak sesuai.');
            return;
        }

        if ($t->receipt && Storage::disk('public')->exists($t->receipt)) {
            Storage::disk('public')->delete($t->receipt);
        }

        $t->delete();

        $this->reset(['deleteId','deleteTitle','deleteConfirm']);
        $this->dispatch('closeModal', id: 'deleteTxModal');
        $this->dispatch('swal', title: 'Berhasil', text: 'Transaksi dihapus', icon: 'success');
    }
}
