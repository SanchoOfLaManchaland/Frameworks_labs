<?php

namespace App\Security;

use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Security\Core\Exception\AccessDeniedException;
use Symfony\Component\Security\Core\Exception\AuthenticationException;
use Symfony\Component\Security\Http\Authentication\AuthenticationFailureHandlerInterface;
use Symfony\Component\Security\Http\Authorization\AccessDeniedHandlerInterface;
use Symfony\Component\Security\Http\EntryPoint\AuthenticationEntryPointInterface;

class ApiSecurityHandler implements AuthenticationEntryPointInterface, AccessDeniedHandlerInterface, AuthenticationFailureHandlerInterface
{
    // 401: ?????? ?????
    public function start(Request $request, ?AuthenticationException $authException = null): Response
    {
        return new JsonResponse(['error' => 'Authentication required'], 401, ['WWW-Authenticate' => 'Bearer']);
    }

    // 403: ???? ?? ?????????
    public function handle(Request $request, AccessDeniedException $accessDeniedException): Response
    {
        return new JsonResponse(['error' => 'Access denied: insufficient role'], 403);
    }

    // 401: ????? ????????? ??? ????????????
    public function onAuthenticationFailure(Request $request, AuthenticationException $exception): Response
    {
        return new JsonResponse(['error' => 'Invalid or expired token'], 401, ['WWW-Authenticate' => 'Bearer']);
    }
}
