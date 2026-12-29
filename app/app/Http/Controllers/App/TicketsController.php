<?php

namespace App\Http\Controllers\App;

use App\Consts\HttpCode;
use App\Http\Controllers\Controller;
use App\Http\Requests\App\TicketRequest;
use App\Models\Ticket;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TicketsController extends Controller
{
    /**
     * List tickets or render the Vue page.
     *
     * @param Request $request The request data.
     */
    public function __invoke(Request $request): JsonResponse|View
    {
        if (!$request->expectsJson()) {
            return view('app.tickets');
        }

        $tickets = Ticket::query()
            ->when($request->filled('title'), fn ($query) =>
                $query->where('title', 'like', '%' . $request->query('title') . '%')
            )->orderBy(
                $this->orderColumn($request, ['id', 'title', 'price'], 'id'),
                $this->orderDirection($request)
            )->paginate($this->perPage($request));

        return response()->json($tickets);
    }

    /**
     * Return a ticket or render its form.
     *
     * @param Request $request The request data.
     * @param Ticket $ticket The ticket record.
     */
    public function edit(Request $request, Ticket $ticket): JsonResponse|View
    {
        return $request->expectsJson()
            ? response()->json([
                ...$ticket->only(['id', 'title', 'description']),
                'price' => $ticket->display_price,
            ])
            : view('app.tickets');
    }

    /**
     * Store a ticket.
     *
     * @param TicketRequest $request The validated ticket data.
     */
    public function store(TicketRequest $request): JsonResponse
    {
        $ticket = Ticket::create($request->validated());

        return $this->redirect('app.tickets.edit', $ticket->id, HttpCode::Created);
    }

    /**
     * Update a ticket.
     *
     * @param TicketRequest $request The validated ticket data.
     * @param Ticket $ticket The ticket record.
     */
    public function update(TicketRequest $request, Ticket $ticket): JsonResponse
    {
        $ticket->update($request->validated());

        return response()->json([
            ...$ticket->only(['id', 'title', 'description']),
            'price' => $ticket->display_price,
        ]);
    }

    /**
     * Delete a ticket.
     *
     * @param Request $request The request data.
     * @param Ticket $ticket The ticket record.
     */
    public function destroy(Request $request, Ticket $ticket): JsonResponse
    {
        $ticket->delete();

        return $this->redirect('app.tickets.index');
    }
}
