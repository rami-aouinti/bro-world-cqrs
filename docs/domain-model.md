# Domain model

PHP 8.4 asymmetric visibility and property hooks protect the aggregate; typed events use interface properties, readonly classes and backed enums. Commands depend on OrderRepository; the infrastructure repository rehydrates through EventStore and clears pending events after successful save. Existing event payloads and HTTP endpoints remain compatible. Order is an event-sourced entity, not an ORM entity. CustomerName trims whitespace, including during replay. Projections remain synchronous.
