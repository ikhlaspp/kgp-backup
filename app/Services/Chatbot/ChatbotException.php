<?php

namespace App\Services\Chatbot;

use RuntimeException;

/**
 * Thrown when an upstream AI provider fails, is unavailable, or is misconfigured,
 * signalling the orchestrator to fall through to the next layer.
 */
class ChatbotException extends RuntimeException {}
