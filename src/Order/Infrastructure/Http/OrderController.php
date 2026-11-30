<?php
declare(strict_types=1);
namespace App\Order\Infrastructure\Http;
use App\Order\Application\Command\{PlaceOrder, ConfirmOrder};
use App\Order\Application\Query\GetOrder;
use App\Order\Domain\ConcurrencyConflict;
use Symfony\Component\HttpFoundation\{Request, JsonResponse};
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Messenger\{MessageBusInterface, HandleTrait};
use Symfony\Component\Messenger\Exception\HandlerFailedException;
use Symfony\Component\Messenger\Stamp\HandledStamp;
final class OrderController {
 public function __construct(private MessageBusInterface $commands, private MessageBusInterface $queries) {}
 #[Route('/health', methods:['GET'])]
 public function health(): JsonResponse { return new JsonResponse(['status'=>'ok']); }
 #[Route('/api/orders', methods:['POST'])]
 public function place(Request $request): JsonResponse {
  return $this->respond(function () use ($request) {
   $data = json_decode($request->getContent(), true, 512, JSON_THROW_ON_ERROR);
   if (!is_array($data) || !is_string($data['id'] ?? null) || !is_string($data['customer'] ?? null)) throw new \InvalidArgumentException('id and customer required');
   $this->commands->dispatch(new PlaceOrder($data['id'], $data['customer']));
   return new JsonResponse(['id'=>$data['id']], 201);
  });
 }
 #[Route('/api/orders/{id}/confirm', methods:['POST'])]
 public function confirm(string $id): JsonResponse {
  return $this->respond(function () use ($id) {
   $this->commands->dispatch(new ConfirmOrder($id));
   return new JsonResponse(null, 204);
  });
 }
 #[Route('/api/orders/{id}', methods:['GET'])]
 public function get(string $id): JsonResponse {
  return $this->respond(function () use ($id) {
   $result = $this->queries->dispatch(new GetOrder($id))->last(HandledStamp::class)->getResult();
   return new JsonResponse($result ?? ['error'=>'Not found'], $result === null ? 404 : 200);
  });
 }
 private function respond(callable $action): JsonResponse {
  try { return $action(); }
  catch (\Throwable $e) {
   if ($e instanceof HandlerFailedException) $e = $e->getPrevious() ?? $e;
   if ($e instanceof \InvalidArgumentException || $e instanceof \JsonException) return new JsonResponse(['error'=>$e->getMessage()],400);
   if ($e instanceof \DomainException || $e instanceof ConcurrencyConflict) return new JsonResponse(['error'=>$e->getMessage()],409);
   throw $e;
  }
 }
}
