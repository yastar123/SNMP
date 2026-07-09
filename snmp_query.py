import asyncio
import json
import sys
from pysnmp.hlapi.v1arch.asyncio import *

async def run():
    host = sys.argv[1]
    community = sys.argv[2]
    oid = sys.argv[3]
    port = int(sys.argv[4]) if len(sys.argv) > 4 else 161
    dispatcher = SnmpDispatcher()
    try:
        result = await get_cmd(
            dispatcher,
            CommunityData(community),
            await UdpTransportTarget.create((host, port)),
            ObjectType(ObjectIdentity(oid)),
        )
        if result[0]:
            print(json.dumps({'error': str(result[0])}))
        else:
            value = result[3][0][1]
            text = getattr(value, 'prettyPrint', None)
            if callable(text):
                text = text()
            else:
                text = str(value)
            print(json.dumps({'value': text}))
    finally:
        pass

asyncio.run(run())
