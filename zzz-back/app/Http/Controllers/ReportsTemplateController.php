<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ReportsTemplate;
use Illuminate\Support\Facades\Log;
use Illuminate\Pagination\LengthAwarePaginator;

class ReportsTemplateController extends Controller
{
    public function addReport(Request $request)
    {
        $rtemplate = new ReportsTemplate();

        $rtemplate->report_category = $request->report_category;
        $rtemplate->report_description = $request->report_description;
        $rtemplate->save();

        return response()->json(['message' => 'Report Category Added.'], 200);
    }

    public function getAllReportTemplate(Request $request)
    {
        $itemsPerPage = $request->get('itemsPerPage', 10);
        $page = $request->get('page');
        $data = ReportsTemplate::getQuery()->select(
            'reports_templates.id',
            'reports_templates.report_category',
            'reports_templates.report_description'
        )->orderBy('reports_templates.id');
        $totalItems = $data->count();
        return response()->json([
            'data' => new LengthAwarePaginator(
                $data->forPage($page, $itemsPerPage)->get(),
                $data->getCountForPagination(),
                $totalItems,
                $page
            )
        ]);
    }

    public function updateReport(Request $request)
    {
        $rpttemplate = ReportsTemplate::find($request->id);

        if ($rpttemplate) {
            $rpttemplate->report_category = $request->report_category;
            $rpttemplate->report_description = $request->report_description;
            $rpttemplate->save();
        }

        return response()->json(['message' => 'Report Updated Successfully.']);
    }

    public function deleteReport(Request $request)
    {
        $report = ReportsTemplate::find($request->id);
        if ($report) {
            $report->delete();
        }

        return response()->json(['message' => 'Report Category has been removed.']);
    }
}
