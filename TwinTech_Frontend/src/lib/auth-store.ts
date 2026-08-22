/**
 * Minimal auth state store accessible outside React (for router beforeLoad guards).
 * Updated by AuthProvider on every state change.
 */

type AuthState = {
  status: "loading" | "authenticated" | "unauthenticated";
  roles: string[];
};

let currentState: AuthState = { status: "loading", roles: [] };

export function getAuthState(): AuthState {
  return currentState;
}

export function setAuthState(state: AuthState) {
  currentState = state;
}
