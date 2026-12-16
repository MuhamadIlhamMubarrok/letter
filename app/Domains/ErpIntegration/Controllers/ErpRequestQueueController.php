<?php

declare(strict_types=1);

namespace App\Domains\ErpIntegration\Controllers;

use App\Domains\ErpIntegration\Actions\CreateIntakeFromErpOrderAction;
use App\Domains\ErpIntegration\Actions\GetPendingLetterRequestsAction;
use App\Http\Controllers\Controller;
use DomainException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ErpRequestQueueController extends Controller
{
    public function index(GetPendingLetterRequestsAction $action): View
    {
        $result = $action->execute();

        return view('digital-story.admin.erp-requests', [
            'pendingOrders' => $result['orders'],
            'pendingCount' => $result['count'],
            'erpAvailable' => $result['erp_available'],
            'erpError' => $result['error'],
        ]);
    }

    public function summary(GetPendingLetterRequestsAction $action): JsonResponse
    {
        return response()->json($action->executeSummary(limit: 5));
    }

    public function createIntake(string $trackingCode, CreateIntakeFromErpOrderAction $action): RedirectResponse
    {
        try {
            $story = $action->execute($trackingCode);

            return redirect()
                ->route('admin.digital-stories.index', ['fulfillment_status' => 'pending_content'])
                ->with('success', "Link isi data customer untuk resi {$story->tracking_code} berhasil dibuat! Silakan kirim link WA ke pemesan.")
                ->with('new_intake_story_id', $story->id)
                ->with('new_intake_url', $story->intake_url)
                ->with('new_intake_wa_url', $story->getIntakeWhatsAppUrl());
        } catch (DomainException $e) {
            return redirect()
                ->route('admin.erp-requests.index')
                ->with('error', $e->getMessage());
        }
    }
}
