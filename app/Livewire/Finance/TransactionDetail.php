// app/Livewire/Finance/TransactionDetail.php
namespace App\Livewire\Finance;
use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class TransactionDetail extends Component {
  use WithFileUploads;
  public $auth,$tx,$newReceipt;

  public function mount($id){
    $this->auth = Auth::user();
    $t = Transaction::owned($this->auth->id)->find($id);
    if(!$t) return redirect()->route('app.finance.index');
    $this->tx = $t;
  }

  public function render(){ return view('livewire.finance.transaction-detail'); }

  public function updateReceipt(){
    $this->validate(['newReceipt'=>'required|image|max:2048']);
    if($this->tx->receipt && Storage::disk('public')->exists($this->tx->receipt)){
      Storage::disk('public')->delete($this->tx->receipt);
    }
    $filename = $this->auth->id.'_'.now()->format('YmdHis').'.'.$this->newReceipt->getClientOriginalExtension();
    $path = $this->newReceipt->storeAs('receipts',$filename,'public');
    $this->tx->update(['receipt'=>$path]);
    $this->reset('newReceipt');
    $this->dispatch('swal', title:'Berhasil', text:'Bukti diperbarui', icon:'success');
    $this->dispatch('closeModal', id:'editReceiptModal');
  }
}
