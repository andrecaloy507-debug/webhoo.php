export default {
  async fetch(request, env, ctx) {
    const VERIFY_TOKEN = "Jafran_Store";
    const url = new URL(request.url);

    // 1. Verifikasi Webhook dari Meta (GET)
    if (request.method === "GET") {
      const mode = url.searchParams.get("hub.mode");
      const token = url.searchParams.get("hub.verify_token");
      const challenge = url.searchParams.get("hub.challenge");

      if (mode === "subscribe" && token === VERIFY_TOKEN) {
        return new Response(challenge ?? "", { status: 200 });
      }
      return new Response("Forbidden", { status: 403 });
    }

    // 2. Menerima event/payload dari Meta (POST)
    if (request.method === "POST") {
      const rawBody = await request.text();
      console.log("WEBHOOK_PAYLOAD:", rawBody);
      return new Response("EVENT_RECEIVED", { status: 200 });
    }

    return new Response("Method Not Allowed", { status: 405 });
  },
};
