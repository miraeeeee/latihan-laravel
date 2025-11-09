// app/Livewire/Finance/TransactionStats.php
namespace App\Livewire\Finance;
use Livewire\Component;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;

class TransactionStats extends Component {
  public $auth; public $seriesIncome = [], $seriesExpense = [], $categories = [];
/*************  ✨ Windsurf Command ⭐  *************/
/**
 * Render the view for the transaction statistics component.
 *
 * @return \Illuminate\View\View
 */
/*******  4e49378c-dfd3-434e-b4a7-8aa140a38259  *******/  public function mount(){
    $this->auth = Auth::user();
    // agregasi bulanan 12 bulan terakhir
    $start = now()->startOfMonth()->subMonths(11);
    $data = Transaction::owned($this->auth->id)
      ->whereBetween('date', [$start->toDateString(), now()->endOfMonth()->toDateString()])
      ->get()
      ->groupBy(fn($t)=>$t->date->format('Y-m'));
    $months = collect(range(0,11))->map(fn($i)=>$start->copy()->addMonths($i)->format('Y-m'));
    $this->categories = $months->map(fn($m)=>\Carbon\Carbon::createFromFormat('Y-m',$m)->translatedFormat('M Y'))->all();
    $this->seriesIncome = $months->map(fn($m)=> optional($data->get($m))->where('type','income')->sum('amount') ?? 0)->all();
    $this->seriesExpense= $months->map(fn($m)=> optional($data->get($m))->where('type','expense')->sum('amount') ?? 0)->all();
  }
  public function render(){ return view('livewire.finance.transaction-stats'); }
}
