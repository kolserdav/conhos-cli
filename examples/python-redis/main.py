import os
from flask import Flask, request
import redis

PORT = int(os.environ["PORT"])

app = Flask(__name__)

redis_client = redis.Redis(
    host=os.environ["REDIS_HOST"],
    port=int(os.environ["REDIS_PORT"]),
    password=os.environ["REDIS_PASSWORD"],
    decode_responses=True,
)


@app.route("/")
def hello_world():
    for name, value in request.headers.items():
        print(f"{name}: {value}")

    visits = redis_client.incr("visits")

    redis_client.set("last_greeting", "Hello, Python 1!")

    return f"Hello, Python with Redis 1! visits={visits}"


if __name__ == "__main__":
    app.run("0.0.0.0", PORT)
