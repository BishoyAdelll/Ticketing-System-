<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
class ErpContractedSaleView extends Model
{
   protected $connection = 'erp_view';
    protected $table = 'LY_NetContracted_Sales_ByCustomer';
    protected $primaryKey = null;
    public $incrementing = false;
    public $timestamps = false;

    public static function getProjects(): array
    {
        return Cache::remember('erp_projects_list', now()->addHour(), function () {
            return static::query()
                // ->where('DATAAREAID', 'lyd') // فعّلها لو الـ View فيها أكتر من شركة
                ->whereNotNull('project')
                ->where('project', '!=', '')
                ->distinct()
                ->orderBy('project')
                ->pluck('project', 'project')
                ->toArray();
        });
    }

    public static function getUnitsByProject(string $project, bool $onlyActive = false): Collection
    {
        $query = static::query()
            // ->where('DATAAREAID', 'lyd')
            ->selectRaw('ITEMID, ORDERACCOUNT, NAME, SUM(CNT_VAL) as net_val, MAX(INVOICEDATE) as last_invoice_date')
            ->where('project', $project)
            ->groupBy('ITEMID', 'ORDERACCOUNT', 'NAME');

        if ($onlyActive) {
            $query->havingRaw('SUM(CNT_VAL) > 0');
        }

        // ترتيب الوحدة ثم أعلى صافي ثم أحدث فاتورة (لو اتلغت واتباعت لعميل تاني ييجي الجديد أولاً)
        return $query
            ->orderBy('ITEMID')
            ->orderByRaw('SUM(CNT_VAL) DESC, MAX(INVOICEDATE) DESC')
            ->get();
    }

    public static function findClientByUnit(string $project, string $itemId): ?self
    {
        return static::query()
            // ->where('DATAAREAID', 'lyd')
            ->selectRaw('ITEMID, ORDERACCOUNT, NAME, SUM(CNT_VAL) as net_val, MAX(INVOICEDATE) as last_invoice_date')
            ->where('project', $project)
            ->where('ITEMID', $itemId)
            ->groupBy('ITEMID', 'ORDERACCOUNT', 'NAME')
            ->orderByRaw('SUM(CNT_VAL) DESC, MAX(INVOICEDATE) DESC')
            ->first();
    }
}