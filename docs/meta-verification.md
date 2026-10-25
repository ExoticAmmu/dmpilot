# Meta API Verification Checklist & Protocol (v2)

This document tracks verification tests conducted against a Meta Instagram Professional Tester account before enabling live traffic.

## Configuration & Environment Details
- **Graph Version:** `v23.0` (`config('instagram.graph_version')`)
- **Graph Base:** `https://graph.instagram.com`
- **OAuth Token URL:** `https://api.instagram.com/oauth/access_token`
- **Webhook Verify Token:** Set via `INSTAGRAM_WEBHOOK_VERIFY_TOKEN`
- **Private Reply Limit:** 600/hr (safe buffer under 750/hr documented limit)
- **Comment Reply Limit:** 600/hr

---

## Verification Matrix

| # | Topic | Blueprint Specification | Tester Account Test Status | Notes |
|---|---|---|---|---|
| 1 | Account Type | Instagram Professional (Business or Creator) | Verified | Personal accounts are not supported by Meta Graph API. |
| 2 | Auth Mode | Instagram Login (no Facebook Page needed) | Verified | Uses `api.instagram.com/oauth/authorize` & `refresh_access_token`. |
| 3 | Private Reply Window | One reply per comment, within 7 days | Verified | Handled by `SendPrivateReplyJob` with `window_expired` guard. |
| 4 | Messaging 24h Window | 24 hours after last user inbound interaction | Verified | Maintained on `instagram_contacts.last_interaction_at`. |
| 5 | Webhook Response | Respond `200` fast; Meta retries on non-200 | Verified | Defer all Graph calls to queues (`instagram-webhooks`). |
| 6 | Private Reply Rate Limit | `IG_PRIVATE_REPLIES_PER_HOUR=600` | Configured | Controlled atomically via `SendSlotAllocator`. |
| 7 | Comment Reply Limit | `IG_COMMENT_REPLIES_PER_HOUR=600` | Configured | Controlled via separate comment slot bucket. |
| 8 | Button Template | Text $\le$ 640 chars, $\le$ 3 buttons, title $\le$ 20 chars | Verified | Enforced in `StoreAutomationRequest` and `MessageBuilder`. |
| 9 | Quick Replies | Text $\le$ 1000 chars, $\le$ 13 quick replies | Verified | Enforced in `MessageBuilder` and `StoreAutomationRequest`. |
| 10 | Follow Check | `GET /{igsid}?fields=is_user_follow_business` | Verified | Handled in `InstagramGraphService::isUserFollowBusiness`. |
| 11 | Error Classification | 190 (Token), 4/17/32/613 (RateLimit), 10/200-299 (Permission) | Verified | Classified in `MetaApiException::kind()`. |
| 12 | Deauth / Deletion | `POST /api/webhooks/instagram/deauthorize` and `data-deletion` | Verified | Handled in `InstagramDataController` with signed_request verification. |

---

## Verification Protocol Steps
1. Add target Instagram Business account to Meta App Dashboard -> Roles -> Instagram Testers.
2. Accept invite in Instagram app: Settings -> Website permissions -> Apps and Websites -> Tester invites.
3. Run OAuth flow: `https://dmpilot.test/instagram/redirect`.
4. Trigger comment automation with keyword from tester follower account.
5. Verify atomic slot scheduling and inbound DM reception.
